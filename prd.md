# Product Requirements Document
# 家電行官方網站

**版本：** v1.0  
**日期：** 2026-05-12  
**狀態：** 前端靜態版已完成，CMS 整合待開發  

---

## 1. 產品概覽

### 1.1 專案背景

台灣本土家電行的官方網站，目標是以現代簡約的形象呈現品牌專業感，同時提供 B2C 與 B2B 客群的完整資訊入口，最終導流至線下或電話/LINE 諮詢。

### 1.2 核心目標

| 目標 | 說明 |
|------|------|
| 品牌建立 | 傳遞「15+ 年專業家電服務」的信賴感 |
| 潛客轉換 | 引導訪客從產品瀏覽到填寫聯絡表單 |
| B2B 開發 | 向工程商、設計師、同業提供合作入口 |
| 差異化定位 | 突出「動物友善」等市場利基特色 |

### 1.3 目標用戶

| 用戶群 | 特徵 | 主要進入頁面 |
|--------|------|-------------|
| 一般消費者 | 家電購買、維修需求 | 首頁 → 產品 → 聯絡 |
| 寵物飼主 | 關注家電安全性與除毛除臭 | 動物友善 → 聯絡 |
| B2B 夥伴 | 工程商 / 室內設計師 / 同業 | 大量採購 → 聯絡 |
| 服務需求者 | 既有客戶安裝、維修、保養 | 服務 → 聯絡 |

---

## 2. 技術規格

### 2.1 技術堆疊（目前）

| 層級 | 技術 |
|------|------|
| 框架 | Astro（靜態輸出） |
| 樣式 | Tailwind CSS v4 |
| 語言 | TypeScript |
| 部署 | 靜態 HTML（`dist/` 輸出） |

### 2.2 技術堆疊（計畫）

| 層級 | 技術 |
|------|------|
| CMS | WordPress（Headless） |
| API | WPGraphQL |
| 整合方式 | Astro SSR 或 Build-time Fetch |

### 2.3 設計系統

**色彩**

| 變數 | Hex | 用途 |
|------|-----|------|
| `--navy` | `#0F1F3D` | 主色：標題、按鈕、背景區塊 |
| `--navy-light` | `#1A3260` | Hover 深化 |
| `--accent` | `#1D4ED8` | 強調：連結、section-line、標籤 |
| `--accent-light` | `#3B82F6` | 次要強調 |
| `--warm-gray` | `#F8F7F5` | 區塊背景 |
| `--border` | `#E5E7EB` | 邊框 |

**字型**

| 用途 | 字體 |
|------|------|
| 標題（中文） | Noto Serif TC 300/400/500/600 |
| 內文（中英） | DM Sans 300/400/500/600 |

**共用 UI 元素**

- `.btn-primary` — 深藍填滿按鈕
- `.btn-outline` — 深藍框線按鈕
- `.card-hover` — 卡片 hover 上浮 + 陰影
- `.section-line` — 40px 藍色分隔線（章節標題前）
- `.grid-bg` — 淺色網格背景紋理
- `.fade-up-[1-4]` — 入場淡入動畫（首頁 Hero 用）
- `.form-input` — 統一表單輸入欄位樣式

---

## 3. 頁面規格

### 3.1 首頁 `/`

**目的：** 品牌第一印象，導流至各核心功能頁。

**區塊結構**

| 區塊 | 說明 |
|------|------|
| Hero | 全高背景、主標語「專業家電，打造理想生活」、2 個 CTA（瀏覽產品 / 立即諮詢）、入場動畫 |
| Stats Bar | Hero 底部固定欄：15+ 年經驗、3,000+ 服務客戶、99% 客戶滿意度 |
| 服務概覽 | 3 欄卡片：安裝服務 / 維修保養 / 專業諮詢，連結至 `/services` |
| 精選產品 | 4 欄網格：智慧空調 / 滾筒洗衣機 / 變頻冰箱 / 除濕機，連結至 `/products` |
| 為什麼選擇我們 | 左側文字 + 優勢列表，右側深藍統計數字方塊 |
| CTA Banner | 深藍全寬 banner，導流至 `/contact` |

**數據（靜態）**

- 15+ 年專業經驗
- 3,000+ 服務客戶
- 99% 客戶滿意度
- 50+ 合作品牌
- 24h 緊急維修

---

### 3.2 服務頁 `/services`

**目的：** 列出所有服務項目，建立完整服務形象，導流預約。

**服務項目（6 項）**

| # | 服務 | 子項目（5 項） |
|---|------|---------------|
| 01 | 到府安裝 | 空調 / 洗衣機 / 冰箱 / 電熱水器 / 嵌入式廚電 |
| 02 | 維修保養 | 故障診斷 / 定期清潔 / 零件更換 / 保固維修 / 緊急24h |
| 03 | 舊機回收 | 免費到府 / 以舊換新 / 合法環保 / 冷媒回收 / 回收憑證 |
| 04 | 選購諮詢 | 空間評估 / 節能分析 / 品牌比較 / 預算規劃 / 線上/到府 |
| 05 | 工程規劃 | 新屋配置 / 辦公室安裝 / 電路評估 / 管線規劃 / 施工驗收 |
| 06 | 延伸保固 | 1/2/3 年方案 / 零件+工資 / 不限次數 / 到府取送 / 代用機 |

**服務流程（4 步驟）**

線上/電話預約 → 確認與報價 → 技師到府服務 → 驗收與回饋

---

### 3.3 產品頁 `/products`

**目的：** 展示代理品牌與產品，支援分類篩選，導流至詢問或 B2B 採購。

**分類標籤（6 項）**

全部 / 冷暖設備 / 廚房電器 / 洗衣設備 / 空氣品質 / 生活家電

**產品清單（12 筆，靜態）**

| 品名 | 分類 | 品牌 | 型號 | 標籤 |
|------|------|------|------|------|
| 變頻分離式冷氣 | 冷暖設備 | Panasonic | CS-LJ22BA2 | 熱銷、一級能效 |
| 滾筒洗衣機 | 洗衣設備 | LG | WD-S16VBD | 新品、一級能效 |
| 法式四門冰箱 | 廚房電器 | Samsung | RF65A977FSR | 一級能效 |
| 空氣清淨機 | 空氣品質 | Dyson | HP09 | 推薦 |
| 除濕機 | 空氣品質 | National | F-Y32GX | 特惠 |
| 嵌入式洗碗機 | 廚房電器 | Bosch | SMV6ZCX00E | 一級能效 |
| 直立式洗衣機 | 洗衣設備 | Whirlpool | WTWA2120G | 二級能效 |
| 電熱水器 | 生活家電 | 鴻茂 | EH-4099TW | — |
| 暖風乾燥機 | 生活家電 | Panasonic | FV-30BUY3R | 新品 |
| 多功能烤箱 | 廚房電器 | Electrolux | EOB9S31WX | — |
| 冷暖移動空調 | 冷暖設備 | Delonghi | PAC AN112 | — |
| 吸塵器 | 生活家電 | Dyson | V15 Detect | 推薦 |

**互動行為**

- 點擊分類標籤 → Client-side JS 篩選卡片（`display: block/none`）
- 目前無個別產品詳細頁（規劃於 CMS 整合後建置）

**底部 B2B Banner**

引導大量採購需求至 `/bulk-purchase`

---

### 3.4 成功案例 `/cases`

**目的：** 以真實案例強化信賴感，佐證服務範疇（住宅到商業）。

**統計數字**

500+ 完成案例 / 50+ 商業合作 / 3,000+ 住宅客戶 / 98% 回頭客比例

**案例列表（6 筆，靜態）**

| ID | 標題 | 類型 | 規模 | 年份 |
|----|------|------|------|------|
| 2024-001 | 北市信義區豪宅整體家電規劃 | 住宅 | 150坪 | 2024 |
| 2024-002 | 大安區精品民宿空調更新 | 商業 | 25間客房 | 2024 |
| 2023-003 | 新北市社區集體換機方案 | 集合住宅 | 120戶 | 2023 |
| 2023-004 | 辦公大樓中央空調輔助系統 | 商辦 | 30層 | 2023 |
| 2023-005 | 寵物友善民宿全套設備 | 商業 | 12間 | 2023 |
| 2022-006 | 台北市餐廳廚電整體規劃 | 餐飲 | 80坪 | 2022 |

**結尾引言**

來自信義區林先生的客戶見證（靜態文字）

---

### 3.5 動物友善 `/animal-friendly`

**目的：** 鎖定寵物飼主利基市場，提供差異化服務定位。

**四大核心特色**

| 特色 | 說明 |
|------|------|
| 無毒保養 | 動物安全清潔材料 |
| 空氣淨化 | 高效除毛除臭過濾 |
| 恆溫控制 | 外出時保持寵物舒適溫度 |
| 靜音設計 | 低噪音不驚擾敏感動物 |

**推薦設備（3 種）**

- HEPA 空氣清淨機（H13 等級、寵物毛髮濾網、活性碳除臭）
- 寵物模式智慧空調（APP 遠端控制、外出寵物模式）
- 寵物專用掃地機器人（防纏繞、自動集塵）

**飼主 FAQ（4 題）**

空調濾網清洗頻率 / 有害清潔劑辨識 / 外出空調設定 / 洗衣機除臭維護

---

### 3.6 大量採購 `/bulk-purchase`

**目的：** 服務 B2B 客群，提供三種合作模式的詳細說明。

**三種合作模式**

| 模式 | 目標客群 | 核心優勢（各5項）|
|------|---------|----------------|
| 大量採購 | 建設商 / 工程商 / 機構單位 | 量大折扣 / 統一到貨安裝 / 一對一業務 / 發票開立 / 分期方案 |
| 同業合作 | 室內設計師 / 裝潢公司 | 設計師折扣 / 介紹獎勵 / 聯合行銷 / 樣品展示 / 快速報價 |
| 同業調撥 | 家電經銷商 / 代理商 | 即時庫存查詢 / 24-48h出貨 / 合理調撥價 / 信用交易 / 優先報貨 |

**合作流程（5 步驟）**

填寫詢價單 → 專人聯繫（1工作天）→ 報價確認 → 簽約下單 → 交貨安裝

**FAQ（4 題）**

最低訂購量 / 混牌採購 / 庫存查詢方式 / 付款方式

---

### 3.7 聯絡我們 `/contact`

**目的：** 最終轉換頁，收集潛客聯繫資料。

**聯絡資訊**

| 管道 | 內容 |
|------|------|
| 電話 | (02) 1234-5678，週一至週六 09:00–18:00 |
| Email | info@homeappliance.com.tw，1 工作天回覆 |
| 地址 | 台北市信義區信義路五段7號（捷運市政府站步行5分鐘） |
| LINE | @homeappliance |

**聯絡表單欄位**

| 欄位 | 必填 | 類型 |
|------|------|------|
| 姓名 | ✓ | text |
| 電話 | ✓ | tel |
| Email | — | email |
| 詢問類別 | — | select（6 選項） |
| 訊息內容 | ✓ | textarea |
| 隱私權同意 | — | checkbox |

**詢問類別選項**

產品選購諮詢 / 安裝服務預約 / 維修保養預約 / 大量採購/同業合作 / 動物友善服務 / 其他

**送出行為（目前）**

前端 JS 假送出，按鈕變為「✓ 訊息已送出」（綠底），尚未串接後端。

---

## 4. 共用元件

### 4.1 Nav.astro

頂部導覽列，包含 Logo 與所有頁面連結，支援 active 狀態底線動畫與手機版漢堡選單。

### 4.2 Footer.astro

全站統一頁尾。

### 4.3 Layout.astro

HTML 骨架，注入 `<head>` meta、字型、全局 CSS，組合 Nav + slot + Footer。

---

## 5. 現階段範疇（已完成）

| 項目 | 狀態 |
|------|------|
| 7 個頁面靜態 HTML | ✅ 完成 |
| 響應式排版（手機/平板/桌面） | ✅ 完成 |
| 產品分類客戶端篩選 | ✅ 完成 |
| 聯絡表單前端驗證與假送出 | ✅ 完成 |
| 設計系統（色彩/字型/元件） | ✅ 完成 |
| 進場動畫（首頁 Hero） | ✅ 完成 |
| SEO meta（title / description） | ✅ 完成 |
| 靜態建置輸出（`dist/`） | ✅ 完成 |

---

## 6. 下一階段規劃（待開發）

### 6.1 WordPress Headless CMS 整合（高優先）

| 功能 | 說明 |
|------|------|
| 產品資料 CMS 化 | WPGraphQL 取代硬編碼產品陣列 |
| 案例管理 | 後台新增/編輯成功案例 |
| 服務項目編輯 | 非工程師可更新服務說明 |
| 聯絡表單後端 | Contact Form 7 或 Gravity Forms + 信箱通知 |

### 6.2 功能擴充（中優先）

| 功能 | 說明 |
|------|------|
| 產品詳細頁 | 個別產品規格、圖片、詢問 CTA |
| Google 地圖嵌入 | 聯絡頁地圖佔位符替換為實際嵌入 |
| 案例圖片 | 上傳實際施工照片，替換圖片佔位符 |
| 線上預約系統 | 日曆選擇服務時段 |

### 6.3 行銷功能（低優先）

| 功能 | 說明 |
|------|------|
| SEO 優化 | sitemap.xml、結構化資料（LocalBusiness schema）|
| Google Analytics | 追蹤頁面流量與表單轉換 |
| LINE 官方帳號串接 | 表單填寫後自動通知 LINE 帳號 |
| 多語言支援 | 繁中 / 英文切換（視需求） |

---

## 7. 非功能需求

| 需求 | 目標 |
|------|------|
| 效能 | Lighthouse Performance ≥ 90（靜態輸出天然優勢） |
| 響應式 | 支援 375px（手機）至 1440px+（桌面）|
| 無障礙 | 語義化 HTML，表單有 label 綁定 |
| 瀏覽器相容 | 最新版 Chrome / Safari / Firefox / Edge |
| 網站安全 | HTTPS（部署端設定），無後端故目前 XSS 風險低 |

---

## 8. 開發環境

```bash
cd homeappliance
npm run dev      # 開發伺服器
npm run build    # 靜態建置輸出至 dist/
npm run preview  # 預覽 dist/ 建置結果
```

---

## 9. Docker 部署架構

### 9.1 檔案結構

```
Homeappliance/
├── docker-compose.yml          ← 主部署設定
├── .env.example                ← 環境變數範本（提交至版控）
├── .env                        ← 實際環境變數（不提交）
└── homeappliance/
    ├── Dockerfile              ← 多階段建置：Node build → Nginx serve
    ├── nginx.conf              ← Astro 靜態站台 Nginx 設定
    └── .dockerignore
```

### 9.2 服務架構

```
Internet
    │
    ▼
Traefik（主機既有，反向代理）
    ├── app.example.com  ──▶  [astro]     Nginx + 靜態 HTML
    └── cms.example.com ──▶  [wordpress] Apache + PHP
                                  │
                          internal 網路（不對外）
                                  │
                                  ▼
                            [mariadb]  MariaDB 11
```

### 9.3 Docker 服務一覽

| 服務 | 映像檔 | 對外網路 | 說明 |
|------|--------|---------|------|
| `astro` | 自建（Node 22 + Nginx alpine） | traefik | 多階段建置，靜態 HTML 由 Nginx 提供 |
| `wordpress` | `wordpress:php8.3-apache` | traefik + internal | Headless CMS，待安裝 WPGraphQL |
| `mariadb` | `mariadb:11` | internal 僅內部 | WordPress 資料庫，不對外暴露 |

### 9.4 網路設計

| 網路名稱 | 類型 | 說明 |
|---------|------|------|
| `traefik`（變數名） | external | 連接主機已存在的 Traefik 網路，名稱由 `TRAEFIK_NETWORK` 控制 |
| `internal` | bridge（私有） | WordPress ↔ MariaDB 通訊專用，外部無法直接存取 |

### 9.5 環境變數

| 變數 | 說明 | 範例值 |
|------|------|--------|
| `TRAEFIK_NETWORK` | 主機 Traefik Docker 網路名稱 | `traefik-public` |
| `FRONTEND_DOMAIN` | Astro 前台網域 | `app.example.com` |
| `WP_DOMAIN` | WordPress 後台網域 | `cms.example.com` |
| `WP_DB_NAME` | 資料庫名稱 | `wordpress` |
| `WP_DB_USER` | 資料庫使用者 | `wp_user` |
| `WP_DB_PASSWORD` | 資料庫密碼 | — |
| `WP_DB_ROOT_PASSWORD` | MariaDB root 密碼 | — |
| `WP_TABLE_PREFIX` | WordPress 資料表前綴 | `wp_`（建議自訂） |

### 9.6 TLS / HTTPS

Traefik 透過 Let's Encrypt 自動申請憑證，compose 中各服務的 label 設定如下：

```
traefik.http.routers.<name>.entrypoints=websecure
traefik.http.routers.<name>.tls=true
traefik.http.routers.<name>.tls.certresolver=letsencrypt
```

> `letsencrypt` 需與主機 Traefik 設定中 `certificatesResolvers` 的名稱一致。

### 9.7 Astro 建置流程（Dockerfile 多階段）

```
Stage 1 (builder)          Stage 2 (runner)
─────────────────          ────────────────
node:22-alpine             nginx:alpine
  npm ci                     COPY dist/ → /usr/share/nginx/html
  npm run build              COPY nginx.conf
  → dist/                    EXPOSE 80
```

### 9.8 部署指令

```bash
# 1. 建立環境變數檔
cp .env.example .env
# 填入真實網域、TRAEFIK_NETWORK、資料庫密碼

# 2. 確認 Traefik 網路存在
docker network ls | grep <TRAEFIK_NETWORK>

# 3. 啟動所有服務
docker compose up -d --build

# 常用維運指令
docker compose logs -f           # 查看所有 log
docker compose logs -f wordpress # 查看單一服務 log
docker compose pull && docker compose up -d  # 更新映像檔
docker compose down              # 停止並移除容器（volumes 保留）
```

---

## 10. 版本更新紀錄

| 版本 | 日期 | 作者 | 說明 |
|------|------|------|------|
| v1.1 | 2026-05-12 | — | 新增第 9 節：Docker 部署架構（Traefik + Astro + WordPress + MariaDB） |
| v1.0 | 2026-05-12 | — | 初版建立，涵蓋 7 頁靜態前端完整規格、設計系統、下一階段規劃 |
