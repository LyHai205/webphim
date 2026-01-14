<!DOCTYPE html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>CGV - Giao Diện Đặt Vé (Tối ưu)</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
      crossorigin="anonymous"
    />
    
  </head>
  <body>
    <header class="header-cgv">
      <div class="container">
        <h3 class="mb-0">Bước 2: Chọn Ghế & Thanh Toán</h3>
        <small
          >Phim: **Lật Mặt 7: Một Điều Ước** | Rạp: CGV Vincom Mega Mall | Suất:
          19:30</small
        >
      </div>
    </header>

    <div class="container my-5">
      <div class="row">
        <div class="col-lg-8">
          <div class="seat-map-area">
            <h4 class="text-center text-secondary mb-4">Sơ Đồ Phòng Chiếu</h4>

            <div class="screen-area">MÀN HÌNH CHIẾU PHIM</div>

            <div class="mb-4">
              <span
                class="badge rounded-pill"
                style="background-color: var(--seat-available)"
                >Thường</span
              >
              <span
                class="badge rounded-pill"
                style="background-color: var(--seat-vip)"
                >VIP</span
              >
              <span
                class="badge rounded-pill"
                style="background-color: var(--seat-sweetbox)"
                >Ghế Đôi</span
              >
              <span class="badge rounded-pill bg-warning text-dark"
                >Đang Chọn</span
              >
              <span class="badge rounded-pill bg-secondary">Đã Bán</span>
            </div>

            <div class="seat-container">
              <div class="seat-row">
                <span class="row-label">A</span>
                <span
                  class="seat"
                  data-name="A1"
                  data-price-type="vip"
                  onclick="toggleSeat(this)"
                  >A1</span
                >
                <span
                  class="seat"
                  data-name="A2"
                  data-price-type="vip"
                  onclick="toggleSeat(this)"
                  >A2</span
                >
                <span
                  class="seat"
                  data-name="A3"
                  data-price-type="vip"
                  onclick="toggleSeat(this)"
                  >A3</span
                >
                <span
                  class="seat"
                  data-name="A4"
                  data-price-type="vip"
                  onclick="toggleSeat(this)"
                  >A4</span
                >
                <span
                  class="seat"
                  data-name="A5"
                  data-price-type="vip"
                  onclick="toggleSeat(this)"
                  >A5</span
                >
                <span
                  class="seat"
                  data-name="A6"
                  data-price-type="vip"
                  onclick="toggleSeat(this)"
                  >A6</span
                >
                <span
                  class="seat"
                  data-name="A7"
                  data-price-type="vip"
                  onclick="toggleSeat(this)"
                  >A7</span
                >

                <div class="aisle bg-light text-muted">LỐI ĐI</div>

                <span
                  class="seat"
                  data-name="A8"
                  data-price-type="vip"
                  onclick="toggleSeat(this)"
                  >A8</span
                >
                <span
                  class="seat unavailable"
                  data-name="A9"
                  data-price-type="vip"
                  >A9</span
                >
                <span
                  class="seat"
                  data-name="A10"
                  data-price-type="vip"
                  onclick="toggleSeat(this)"
                  >A10</span
                >
                <span
                  class="seat"
                  data-name="A11"
                  data-price-type="vip"
                  onclick="toggleSeat(this)"
                  >A11</span
                >
                <span
                  class="seat"
                  data-name="A12"
                  data-price-type="vip"
                  onclick="toggleSeat(this)"
                  >A12</span
                >
                <span
                  class="seat unavailable"
                  data-name="A13"
                  data-price-type="vip"
                  >A13</span
                >
                <span
                  class="seat"
                  data-name="A14"
                  data-price-type="vip"
                  onclick="toggleSeat(this)"
                  >A14</span
                >
                <span class="row-label">A</span>
              </div>

              <div class="seat-row">
                <span class="row-label">B</span>
                <span
                  class="seat"
                  data-name="B1"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >B1</span
                >
                <span
                  class="seat"
                  data-name="B2"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >B2</span
                >
                <span
                  class="seat"
                  data-name="B3"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >B3</span
                >
                <span
                  class="seat"
                  data-name="B4"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >B4</span
                >
                <span
                  class="seat"
                  data-name="B5"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >B5</span
                >
                <span
                  class="seat"
                  data-name="B6"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >B6</span
                >
                <span
                  class="seat"
                  data-name="B7"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >B7</span
                >

                <div class="aisle"></div>

                <span
                  class="seat"
                  data-name="B8"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >B8</span
                >
                <span
                  class="seat"
                  data-name="B9"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >B9</span
                >
                <span
                  class="seat"
                  data-name="B10"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >B10</span
                >
                <span
                  class="seat"
                  data-name="B11"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >B11</span
                >
                <span
                  class="seat"
                  data-name="B12"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >B12</span
                >
                <span
                  class="seat unavailable"
                  data-name="B13"
                  data-price-type="normal"
                  >B13</span
                >
                <span
                  class="seat"
                  data-name="B14"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >B14</span
                >
                <span class="row-label">B</span>
              </div>

              <div class="seat-row">
                <span class="row-label">C</span>
                <span
                  class="seat"
                  data-name="C1"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >C1</span
                >
                <span
                  class="seat"
                  data-name="C2"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >C2</span
                >
                <span
                  class="seat"
                  data-name="C3"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >C3</span
                >
                <span
                  class="seat"
                  data-name="C4"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >C4</span
                >
                <span
                  class="seat"
                  data-name="C5"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >C5</span
                >
                <span
                  class="seat"
                  data-name="C6"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >C6</span
                >
                <span
                  class="seat"
                  data-name="C7"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >C7</span
                >

                <div class="aisle"></div>

                <span
                  class="seat"
                  data-name="C8"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >C8</span
                >
                <span
                  class="seat"
                  data-name="C9"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >C9</span
                >
                <span
                  class="seat"
                  data-name="C10"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >C10</span
                >
                <span
                  class="seat"
                  data-name="C11"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >C11</span
                >
                <span
                  class="seat"
                  data-name="C12"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >C12</span
                >
                <span
                  class="seat"
                  data-name="C13"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >C13</span
                >
                <span
                  class="seat"
                  data-name="C14"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >C14</span
                >
                <span class="row-label">C</span>
              </div>

              <div class="seat-row">
                <span class="row-label">D</span>
                <span
                  class="seat"
                  data-name="D1"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >D1</span
                >
                <span
                  class="seat"
                  data-name="D2"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >D2</span
                >
                <span
                  class="seat"
                  data-name="D3"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >D3</span
                >
                <span
                  class="seat"
                  data-name="D4"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >D4</span
                >
                <span
                  class="seat"
                  data-name="D5"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >D5</span
                >
                <span
                  class="seat"
                  data-name="D6"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >D6</span
                >
                <span
                  class="seat"
                  data-name="D7"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >D7</span
                >

                <div class="aisle"></div>

                <span
                  class="seat"
                  data-name="D8"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >D8</span
                >
                <span
                  class="seat"
                  data-name="D9"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >D9</span
                >
                <span
                  class="seat"
                  data-name="D10"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >D10</span
                >
                <span
                  class="seat"
                  data-name="D11"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >D11</span
                >
                <span
                  class="seat"
                  data-name="D12"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >D12</span
                >
                <span
                  class="seat"
                  data-name="D13"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >D13</span
                >
                <span
                  class="seat"
                  data-name="D14"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >D14</span
                >
                <span class="row-label">D</span>
              </div>

              <div class="seat-row" style="margin-bottom: 20px">
                <span class="row-label">E</span>
                <span
                  class="seat"
                  data-name="E1"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >E1</span
                >
                <span
                  class="seat"
                  data-name="E2"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >E2</span
                >
                <span
                  class="seat"
                  data-name="E3"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >E3</span
                >
                <span
                  class="seat"
                  data-name="E4"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >E4</span
                >
                <span
                  class="seat"
                  data-name="E5"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >E5</span
                >
                <span
                  class="seat"
                  data-name="E6"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >E6</span
                >
                <span
                  class="seat"
                  data-name="E7"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >E7</span
                >

                <div class="aisle"></div>

                <span
                  class="seat"
                  data-name="E8"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >E8</span
                >
                <span
                  class="seat"
                  data-name="E9"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >E9</span
                >
                <span
                  class="seat"
                  data-name="E10"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >E10</span
                >
                <span
                  class="seat"
                  data-name="E11"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >E11</span
                >
                <span
                  class="seat"
                  data-name="E12"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >E12</span
                >
                <span
                  class="seat"
                  data-name="E13"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >E13</span
                >
                <span
                  class="seat"
                  data-name="E14"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >E14</span
                >
                <span class="row-label">E</span>
              </div>

              <div class="seat-row">
                <span class="row-label">F</span>
                <span
                  class="seat"
                  data-name="F1"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >F1</span
                >
                <span
                  class="seat"
                  data-name="F2"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >F2</span
                >
                <span
                  class="seat"
                  data-name="F3"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >F3</span
                >
                <span
                  class="seat"
                  data-name="F4"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >F4</span
                >
                <span
                  class="seat"
                  data-name="F5"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >F5</span
                >
                <span
                  class="seat"
                  data-name="F6"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >F6</span
                >
                <span
                  class="seat"
                  data-name="F7"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >F7</span
                >

                <div class="aisle"></div>

                <span
                  class="seat"
                  data-name="F8"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >F8</span
                >
                <span
                  class="seat"
                  data-name="F9"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >F9</span
                >
                <span
                  class="seat"
                  data-name="F10"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >F10</span
                >
                <span
                  class="seat"
                  data-name="F11"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >F11</span
                >
                <span
                  class="seat"
                  data-name="F12"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >F12</span
                >
                <span
                  class="seat"
                  data-name="F13"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >F13</span
                >
                <span
                  class="seat"
                  data-name="F14"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >F14</span
                >
                <span class="row-label">F</span>
              </div>

              <div class="seat-row">
                <span class="row-label">G</span>
                <span
                  class="seat"
                  data-name="G1"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >G1</span
                >
                <span
                  class="seat"
                  data-name="G2"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >G2</span
                >
                <span
                  class="seat"
                  data-name="G3"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >G3</span
                >
                <span
                  class="seat"
                  data-name="G4"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >G4</span
                >
                <span
                  class="seat"
                  data-name="G5"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >G5</span
                >
                <span
                  class="seat"
                  data-name="G6"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >G6</span
                >
                <span
                  class="seat"
                  data-name="G7"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >G7</span
                >

                <div class="aisle"></div>

                <span
                  class="seat"
                  data-name="G8"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >G8</span
                >
                <span
                  class="seat"
                  data-name="G9"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >G9</span
                >
                <span
                  class="seat"
                  data-name="G10"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >G10</span
                >
                <span
                  class="seat"
                  data-name="G11"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >G11</span
                >
                <span
                  class="seat"
                  data-name="G12"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >G12</span
                >
                <span
                  class="seat"
                  data-name="G13"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >G13</span
                >
                <span
                  class="seat"
                  data-name="G14"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >G14</span
                >
                <span class="row-label">G</span>
              </div>

              <div class="seat-row">
                <span class="row-label">H</span>
                <span
                  class="seat"
                  data-name="H1"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >H1</span
                >
                <span
                  class="seat"
                  data-name="H2"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >H2</span
                >
                <span
                  class="seat"
                  data-name="H3"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >H3</span
                >
                <span
                  class="seat"
                  data-name="H4"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >H4</span
                >
                <span
                  class="seat"
                  data-name="H5"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >H5</span
                >
                <span
                  class="seat"
                  data-name="H6"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >H6</span
                >
                <span
                  class="seat"
                  data-name="H7"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >H7</span
                >

                <div class="aisle"></div>

                <span
                  class="seat"
                  data-name="H8"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >H8</span
                >
                <span
                  class="seat"
                  data-name="H9"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >H9</span
                >
                <span
                  class="seat"
                  data-name="H10"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >H10</span
                >
                <span
                  class="seat"
                  data-name="H11"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >H11</span
                >
                <span
                  class="seat"
                  data-name="H12"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >H12</span
                >
                <span
                  class="seat"
                  data-name="H13"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >H13</span
                >
                <span
                  class="seat"
                  data-name="H14"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >H14</span
                >
                <span class="row-label">H</span>
              </div>

              <div class="seat-row">
                <span class="row-label">I</span>
                <span
                  class="seat"
                  data-name="I1"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >I1</span
                >
                <span
                  class="seat"
                  data-name="I2"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >I2</span
                >
                <span
                  class="seat"
                  data-name="I3"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >I3</span
                >
                <span
                  class="seat"
                  data-name="I4"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >I4</span
                >
                <span
                  class="seat"
                  data-name="I5"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >I5</span
                >
                <span
                  class="seat"
                  data-name="I6"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >I6</span
                >
                <span
                  class="seat"
                  data-name="I7"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >I7</span
                >

                <div class="aisle"></div>

                <span
                  class="seat"
                  data-name="I8"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >I8</span
                >
                <span
                  class="seat"
                  data-name="I9"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >I9</span
                >
                <span
                  class="seat"
                  data-name="I10"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >I10</span
                >
                <span
                  class="seat"
                  data-name="I11"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >I11</span
                >
                <span
                  class="seat"
                  data-name="I12"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >I12</span
                >
                <span
                  class="seat"
                  data-name="I13"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >I13</span
                >
                <span
                  class="seat"
                  data-name="I14"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >I14</span
                >
                <span class="row-label">I</span>
              </div>

              <div class="seat-row" style="margin-bottom: 30px">
                <span class="row-label">J</span>
                <span
                  class="seat"
                  data-name="J1"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >J1</span
                >
                <span
                  class="seat"
                  data-name="J2"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >J2</span
                >
                <span
                  class="seat"
                  data-name="J3"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >J3</span
                >
                <span
                  class="seat"
                  data-name="J4"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >J4</span
                >
                <span
                  class="seat"
                  data-name="J5"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >J5</span
                >
                <span
                  class="seat"
                  data-name="J6"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >J6</span
                >
                <span
                  class="seat"
                  data-name="J7"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >J7</span
                >

                <div class="aisle"></div>

                <span
                  class="seat"
                  data-name="J8"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >J8</span
                >
                <span
                  class="seat"
                  data-name="J9"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >J9</span
                >
                <span
                  class="seat"
                  data-name="J10"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >J10</span
                >
                <span
                  class="seat"
                  data-name="J11"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >J11</span
                >
                <span
                  class="seat"
                  data-name="J12"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >J12</span
                >
                <span
                  class="seat"
                  data-name="J13"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >J13</span
                >
                <span
                  class="seat"
                  data-name="J14"
                  data-price-type="normal"
                  onclick="toggleSeat(this)"
                  >J14</span
                >
                <span class="row-label">J</span>
              </div>

              <hr />
              <h6 class="text-danger text-center mb-3">SWEETBOX (GHẾ ĐÔI)</h6>
              <div class="seat-row">
                <span class="row-label text-danger fw-bold">K</span>
                <div
                  class="seat-pair-container"
                  data-seats="K1,K2"
                  data-price-type="sweetbox"
                  onclick="toggleSweetbox(this)"
                >
                  <span class="seat sweetbox">K1</span>
                  <span class="seat sweetbox">K2</span>
                </div>
                <div
                  class="seat-pair-container"
                  data-seats="K3,K4"
                  data-price-type="sweetbox"
                  onclick="toggleSweetbox(this)"
                >
                  <span class="seat sweetbox">K3</span>
                  <span class="seat sweetbox">K4</span>
                </div>
                <div
                  class="seat-pair-container"
                  data-seats="K5,K6"
                  data-price-type="sweetbox"
                  onclick="toggleSweetbox(this)"
                >
                  <span class="seat sweetbox">K5</span>
                  <span class="seat sweetbox">K6</span>
                </div>
                <div
                  class="seat-pair-container"
                  data-seats="K7,K8"
                  data-price-type="sweetbox"
                  onclick="toggleSweetbox(this)"
                >
                  <span class="seat sweetbox">K7</span>
                  <span class="seat sweetbox">K8</span>
                </div>

                <div class="aisle"></div>
                <div
                  class="seat-pair-container"
                  data-seats="K9,K10"
                  data-price-type="sweetbox"
                  onclick="toggleSweetbox(this)"
                >
                  <span class="seat sweetbox">K9</span>
                  <span class="seat sweetbox">K10</span>
                </div>
                <div
                  class="seat-pair-container unavailable"
                  data-seats="K11,K12"
                  data-price-type="sweetbox"
                  onclick="alert('Ghế đôi đã bán!')"
                >
                  <span class="seat sweetbox">K11</span>
                  <span class="seat sweetbox">K12</span>
                </div>
                <div
                  class="seat-pair-container"
                  data-seats="K13,K14"
                  data-price-type="sweetbox"
                  onclick="toggleSweetbox(this)"
                >
                  <span class="seat sweetbox">K13</span>
                  <span class="seat sweetbox">K14</span>
                </div>
                <span class="row-label text-danger fw-bold">K</span>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-4">
          <div class="card summary-card sticky-top" style="top: 20px">
            <div class="card-header bg-primary text-white">
              <h5 class="mb-0">Tóm Tắt Đơn Hàng</h5>
            </div>
            <div class="card-body">
              <p class="mb-1"><strong>Phim:</strong> Lật Mặt 7</p>
              <p class="mb-1"><strong>Thời gian:</strong> 19:30 (01/12/2025)</p>
              <hr />
              <p class="mb-2">
                <strong>Ghế đã chọn:</strong>
                <span id="selected-seats-info" class="fw-bold text-danger"
                  >Chưa chọn</span
                >
              </p>
              <p class="mb-3">
                <strong>Số lượng vé:</strong> <span id="ticket-count">0</span>
              </p>

              <div
                class="d-flex justify-content-between fw-bold fs-4 border-top pt-2"
              >
                <span>TỔNG CỘNG:</span>
                <span id="total-price" class="text-danger">0đ</span>
              </div>

              <div class="d-grid mt-4">
                <a
                  class="btn btn-primary btn-lg"
                  href="ThanhToan.html"
                  id="payment-btn"
                >
                  TIẾP TỤC THANH TOÁN
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
      crossorigin="anonymous"
    ></script>

    <script>
      // Khai báo giá vé cố định
      const PRICES = {
        normal: 75000,
        vip: 100000,
        sweetbox: 180000, // Giá cho cả cặp (2 vé)
      };

      // Hàm lấy giá dựa trên data attribute
      function getPrice(type) {
        return PRICES[type] || 0;
      }

      // Chức năng chọn/bỏ chọn ghế đơn
      function toggleSeat(element) {
        if (!element.classList.contains("unavailable")) {
          element.classList.toggle("selected");
          updateSelectedSeatsInfo();
        }
      }

      // Chức năng chọn/bỏ chọn ghế đôi
      function toggleSweetbox(element) {
        if (!element.classList.contains("unavailable")) {
          element.classList.toggle("selected");
          updateSelectedSeatsInfo();
        }
      }

      // Cập nhật thông tin và tổng tiền (Logic chính xác)
      function updateSelectedSeatsInfo() {
        // Lấy tất cả ghế đơn đang chọn
        const selectedSingleSeats = document.querySelectorAll(
          ".seat:not(.sweetbox).selected"
        );
        // Lấy tất cả ghế đôi đang chọn (là container)
        const selectedSweetboxes = document.querySelectorAll(
          ".seat-pair-container.selected"
        );

        let seatNames = [];
        let totalTickets = 0;
        let totalPrice = 0;

        // 1. Tính toán Ghế Đơn (Normal/VIP)
        selectedSingleSeats.forEach((seat) => {
          const type = seat.dataset.priceType;

          seatNames.push(seat.dataset.name);
          totalPrice += getPrice(type);
          totalTickets += 1;

          // Cập nhật class CSS (Đã bỏ qua trong HTML, nên phải thêm ở đây)
          seat.classList.remove("vip", "available");
          seat.classList.add(type);
        });

        // 2. Tính toán Ghế Đôi (Sweetbox)
        selectedSweetboxes.forEach((pair) => {
          const type = pair.dataset.priceType; // sweetbox

          seatNames.push(`[${pair.dataset.seats}]`);
          totalPrice += getPrice(type);
          totalTickets += 2; // Ghế đôi luôn tính 2 vé
        });

        // 3. Cập nhật giao diện
        document.getElementById("selected-seats-info").textContent =
          seatNames.join(", ") || "Chưa chọn";
        document.getElementById("ticket-count").textContent = totalTickets;
        document.getElementById(
          "total-price"
        ).textContent = `${totalPrice.toLocaleString("vi-VN")}đ`;
      }

      // Khởi tạo thông tin (Quan trọng: Phải khởi tạo sau khi cấu trúc DOM đã sẵn sàng)
      document.addEventListener("DOMContentLoaded", updateSelectedSeatsInfo);

      // Logic tối ưu: Thêm class màu sắc ban đầu cho các ghế đơn
      document.querySelectorAll(".seat:not(.sweetbox)").forEach((seat) => {
        const type = seat.dataset.priceType;
        if (!seat.classList.contains("unavailable")) {
          seat.classList.add(type);
        }
      });
    </script>
  </body>
</html>

