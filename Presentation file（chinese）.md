# 校园二手跳蚤市场系统使用文档

# 一、系统概述

本系统是一款面向校园用户的二手商品交易平台，支持买家、卖家两种角色，实现二手商品的发布、浏览、购买、订单管理等核心功能，界面简洁美观，适配校园场景，操作简单易懂。

核心功能：用户注册/登录、卖家商品管理（发布/编辑/删除）、买家商品浏览/加购/结算、订单管理（买家查看订单、卖家查看订单），所有操作均有权限控制，保证数据安全。

# 二、环境准备

## 2\.1 运行环境

- 服务器：PHP

- 数据库：MySQL（flea）

- 浏览器：联想浏览器

- 其他：需创建「uploads」文件夹（用于存储商品图片，无需手动上传文件，系统自动生成）

## 2\.2 数据库配置

1\. 打开数据库连接文件 `db\.php`，确认以下配置与本地MySQL环境一致：

```php
// db.php 核心配置
$host = 'localhost';       // 数据库地址（本地默认无需修改）
$dbname = 'flea';          // 数据库名（需提前在MySQL中创建名为flea的数据库）
$user = 'root';            // MySQL用户名（默认root）
$pass = '';                // MySQL密码（默认空，若本地有密码需填写）
```

2\. 手动创建数据库表（3张核心表），SQL语句如下（可直接在MySQL中执行）：

```sql
-- 1. 用户表（users）：存储用户注册信息
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    userName VARCHAR(50) NOT NULL UNIQUE,
    studentID VARCHAR(10) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(10) NOT NULL -- 角色：buyer（买家）、seller（卖家）
);

-- 2. 商品表（goods）：存储商品信息
CREATE TABLE goods (
    id INT AUTO_INCREMENT PRIMARY KEY,
    goodsName VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    content VARCHAR(500) NOT NULL,
    img VARCHAR(255), -- 商品图片路径
    userName VARCHAR(50) NOT NULL, -- 商品发布者（卖家）
    seller VARCHAR(50) NOT NULL, -- 卖家账号（与userName一致）
    sold TINYINT(1) DEFAULT 0 -- 0：未售，1：已售
);

-- 3. 购物车表（cart）：存储买家购物车信息
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    userName VARCHAR(50) NOT NULL, -- 购物车所属买家
    goodsName VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL
);

-- 4. 订单表（orders）：存储订单信息
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    goodsName VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    seller VARCHAR(50) NOT NULL, -- 卖家账号
    buyer VARCHAR(50) NOT NULL, -- 买家账号
    address VARCHAR(255) NOT NULL, -- 收货地址
    phone VARCHAR(20) NOT NULL, -- 联系电话
    status VARCHAR(20) NOT NULL DEFAULT 'Paid' -- 订单状态（默认已支付）
);
```

# 三、系统功能与操作步骤

## 3\.1 通用操作：注册与登录

所有用户需先注册账号，选择角色（买家/卖家），登录后才能使用对应功能。

1. 打开系统首页 `index\.php`，点击「注册」按钮，填写注册信息（姓名、10位学号、密码），选择角色（buyer/ seller）。

2. 注册验证：系统会检查姓名非空、学号为10位、学号不重复，密码会加密存储到数据库，注册成功后提示跳转至登录页。

3. 登录操作：输入学号、密码，选择对应角色，登录成功后跳转至对应角色的主页面（买家→商品浏览页，卖家→商品发布页）。

## 3\.2 卖家操作流程

### 3\.2\.1 发布商品

1. 卖家登录后，自动跳转至商品发布页 `seller\.php`。

2. 填写商品信息：商品名称、价格、描述，可选择上传商品图片（可选，不上传则显示默认无图标识）。

3. 点击「Upload」按钮，商品信息存入数据库，跳转至「我的商品」页面，完成发布。

### 3\.2\.2 查看/编辑/删除商品

1. 在商品发布页或任意页面，点击左上角「← Back」或相关跳转按钮，进入「我的商品」页面 `view\_my\_goods\.php`。

2. 查看商品：页面分页显示当前卖家发布的所有商品，包含商品图片、名称、价格、描述，已售商品会显示「✅ SOLD」标识。

3. 编辑商品：点击商品右侧「edit」按钮，进入编辑页面 `edit\_goods\.php`，可修改商品名称、价格、描述，可上传新图片（不上传则保留原图），修改完成点击「Save Changes」，跳转回「我的商品」页面。

4. 删除商品：点击商品右侧「delete」按钮，弹出确认提示，点击「确认」删除商品，删除后自动刷新页面。

### 3\.2\.3 查看收到的订单

1. 在「我的商品」页面，点击「 My Orders」按钮，进入卖家订单页 `seller\_orders\.php`。

2. 页面显示当前卖家收到的所有订单，包含商品名称、价格、买家账号、收货地址、联系电话、订单状态。

3. 点击左上角「← Back」按钮，可返回至商品发布页。

## 3\.3 买家操作流程

### 3\.3\.1 浏览商品

1. 买家登录后，自动跳转至商品浏览页 `buyer\.php`。

2. 商品分页显示（一页6个），最新发布的商品排在最前面，已售商品显示「 SOLD」标识，不可购买。

3. 图片放大：点击商品图片，可全屏放大查看，点击任意位置关闭放大窗口。

4. 顶部按钮：点击「🛒 Cart」进入购物车，点击「 Orders」进入我的订单。

### 3\.3\.2 加入购物车与结算

1. 加入购物车：在商品浏览页，点击未售商品下方「Add to Cart」按钮，商品加入当前买家的购物车。

2. 查看购物车：点击顶部「🛒 Cart」，进入购物车页面 `cart\.php`，显示所有加入购物车的商品。

3. 删除购物车商品：点击商品右侧「Delete」按钮，确认后删除该商品，页面自动刷新。

4. 结算订单：在购物车页面，填写收货地址和联系电话，点击「Checkout」按钮，提交订单。

5. 结算后：系统自动生成订单、标记商品为已售、清空购物车，弹出提示并跳转至「我的订单」页面。

### 3\.3\.3 查看我的订单

1. 在商品浏览页或购物车页面，点击顶部「 Orders」按钮，进入买家订单页 `orders\.php`。

2. 页面显示当前买家的所有订单，包含商品名称、价格、收货地址、联系电话、订单状态。

3. 点击左上角「← Back」按钮，可返回至上一页。

# 四、常见问题与注意事项

## 4\.1 常见问题



- 问题1：商品图片无法显示？
解答：确认「uploads」文件夹已创建，且文件夹有读写权限；图片路径是否正确（系统自动处理路径，无需手动修改）。

- 问题2：无法删除/编辑商品？
解答：系统仅允许卖家删除编辑自己发布的商品，检查登录账号与商品发布者账号是否一致。



## 4\.2 注意事项

- 注册时学号必须为10位，且不可重复，密码会加密存储，保障账号安全。

- 卖家发布商品时，图片建议选择清晰的图片，便于买家查看。

- 买家结算时，需准确填写收货地址和联系电话，便于卖家联系。

- 商品一旦售出，系统会自动标记为「已售」，无法再次加入购物车和购买。

- 退出系统时，可点击首页「Select Identity」按钮，清除会话信息，安全退出。

# 五、系统文件说明

|文件名|功能说明|
|---|---|
|index\.php|系统首页，提供登录、注册入口，角色选择|
|register\.php|用户注册页面，实现注册验证、密码加密存储|
|User\.class\.php|用户工具类，处理登录验证、学号查重|
|db\.php|数据库连接文件，配置数据库连接信息|
|seller\.php|卖家商品发布页面|
|view\_my\_goods\.php|卖家查看/编辑/删除商品页面|
|edit\_goods\.php|卖家编辑商品页面|
|delete\_goods\.php|卖家删除商品后台处理文件|
|seller\_orders\.php|卖家查看收到的订单页面|
|buyer\.php|买家浏览所有商品页面|
|cart\.php|买家购物车页面，实现加购、删除、结算|
|orders\.php|买家查看自己订单的页面|
|add\_cart\.php|买家加入购物车后台处理文件|


