<form action="page/search.php" id="searchForm" method="post" >
    <div class="search-bar" style="background-color: #E3F2FD;">        
      <label for="city">Thành phố:</label>
      <select id="city" name="city">
        <option value="0" selected>--Chọn Thành phố--</option>
        </select>

      <label for="district">Quận/Huyện:</label>
      <select id="district" name="district" disabled>
        <option value="0" selected>--Chọn Quận/Huyện--</option>
        </select>

      <label for="ward">Phường/Xã:</label>
      <select id="ward" name="ward" disabled>
        <option value="0" selected>--Chọn Phường/Xã--</option>
        </select>
        
      <label for="gia">Giá phòng:</label>
      <select id="gia" name="gia">
        <option value="0">--Tất cả giá phòng--</option>
        <option value="1">Dưới 1 triệu</option>
        <option value="3">1 - 3 triệu</option>
        <option value="5">3 - 5 triệu</option>
        <option value="7">5 - 7 triệu</option>
        <option value="9">Trên 7 triệu</option>
        </select>

      <label for="dien_tich">Diện tích:</label>
      <select id="dien_tich" name="dien_tich">
        <option value="0">--Tất cả diện tích--</option>
        <option value="20">Dưới 20m²</option>
        <option value="50">20 - 50m²</option>
        <option value="80">50 - 80m²</option>
        <option value="90">Trên 80m²</option>
        </select>

      <label for="tt_p">Trạng thái phòng:</label>
      <select id="tt_p" name="tt_p">
        <option value="0">--Tất cả--</option>
        <option value="1">Đã có người đặt</option>
        <option value="2">Chưa có người đặt</option>
        <option value="3">Đã có người ở</option>
        <!-- <option value="3">Đang bảo trì</option> -->
        </select>

      <button type="submit" >Tìm kiếm</button>
    </div>
  </form>
	