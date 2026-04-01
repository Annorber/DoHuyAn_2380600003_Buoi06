<?php include 'app/views/shares/header.php'; ?>

<style>
/* PAGE HEADER */
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 16px;
    border-bottom: 2px solid #ee4d2d;
}
.page-header h2 {
    font-size: 1.35rem;
    font-weight: 700;
    color: #333;
    display: flex;
    align-items: center;
    gap: 8px;
}
.btn-add {
    background: linear-gradient(135deg, #ee4d2d, #ff6533);
    color: #fff;
    text-decoration: none;
    padding: 10px 22px;
    border-radius: 4px;
    font-weight: 600;
    font-size: .9rem;
    display: flex;
    align-items: center;
    gap: 7px;
    transition: opacity .2s, transform .2s;
    box-shadow: 0 2px 8px rgba(238,77,45,.35);
}
.btn-add:hover { opacity: .88; transform: translateY(-1px); }

/* PRODUCT GRID */
.product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
    gap: 16px;
}

.product-card {
    background: #fff;
    border-radius: 6px;
    overflow: hidden;
    box-shadow: 0 1px 4px rgba(0,0,0,.1);
    transition: box-shadow .25s, transform .25s;
    cursor: pointer;
    position: relative;
}
.product-card:hover {
    box-shadow: 0 6px 20px rgba(0,0,0,.15);
    transform: translateY(-4px);
}

/* BADGE sale */
.badge-sale {
    position: absolute;
    top: 8px; left: 8px;
    background: #ee4d2d;
    color: #fff;
    font-size: .65rem;
    font-weight: 700;
    padding: 2px 6px;
    border-radius: 3px;
    text-transform: uppercase;
}

.product-img-wrap {
    width: 100%;
    aspect-ratio: 1 / 1;
    overflow: hidden;
    background: #f9f9f9;
    display: flex;
    align-items: center;
    justify-content: center;
}
.product-img-wrap img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .3s;
}
.product-card:hover .product-img-wrap img {
    transform: scale(1.05);
}
.no-img-placeholder {
    color: #ccc;
    font-size: 3.5rem;
}

.product-info { padding: 10px 12px 14px; }
.product-name {
    font-size: .88rem;
    font-weight: 600;
    color: #333;
    overflow: hidden;
    text-overflow: ellipsis;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    text-decoration: none;
    display: block;
    margin-bottom: 4px;
    min-height: 38px;
    line-height: 1.4;
}
.product-name:hover { color: #ee4d2d; }
.product-cat {
    font-size: .73rem;
    color: #999;
    margin-bottom: 8px;
}
.product-price {
    color: #ee4d2d;
    font-size: 1.05rem;
    font-weight: 700;
    margin-bottom: 10px;
}

.product-actions {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
}
.btn-action {
    flex: 1;
    padding: 6px 0;
    border: 1px solid transparent;
    border-radius: 3px;
    font-size: .75rem;
    font-weight: 600;
    text-align: center;
    cursor: pointer;
    text-decoration: none;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 4px;
    transition: all .2s;
    white-space: nowrap;
}
.btn-cart  { background: #ee4d2d; color: #fff; border-color: #ee4d2d; }
.btn-cart:hover { background: #d63d1f; }
.btn-edit  { background: #fff; color: #ee4d2d; border-color: #ee4d2d; }
.btn-edit:hover { background: #fff3ef; }
.btn-del   { background: #fff; color: #999;    border-color: #ddd; }
.btn-del:hover { background: #fff0f0; border-color: #e55; color: #c33; }

/* EMPTY STATE */
.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #aaa;
}
.empty-state i { font-size: 4rem; margin-bottom: 16px; display: block; }
.empty-state p { font-size: 1rem; }
/* BANNER SLIDER */
.home-banners { margin-bottom: 25px; display: flex; gap: 10px; height: 340px; }
.banner-main { flex: 2; position: relative; border-radius: 8px; overflow: hidden; }
.banner-slide { position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; opacity: 0; transition: opacity 0.5s ease; }
.banner-slide.active { opacity: 1; z-index: 1; }
.banner-dots { position: absolute; bottom: 10px; left: 50%; transform: translateX(-50%); display: flex; gap: 6px; z-index: 2; }
.dot { width: 8px; height: 8px; background: rgba(0,0,0,0.3); border-radius: 50%; cursor: pointer; transition: 0.3s;}
.dot.active { background: #ee4d2d; width: 22px; border-radius: 4px; }
.banner-sub { flex: 1; display: flex; flex-direction: column; gap: 10px; }
.banner-sub img { width: 100%; height: calc(170px - 5px); object-fit: cover; border-radius: 8px; }

/* CATEGORY GRID (SHOPEE STYLE) */
.category-section { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 1px 4px rgba(0,0,0,.05); margin-bottom: 30px; }
.category-title { font-size: 1.1rem; font-weight: 600; color: #555; margin-bottom: 15px; text-transform: uppercase; }
.category-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(110px, 1fr)); gap: 15px; }
.category-item { display: flex; flex-direction: column; align-items: center; justify-content: flex-start; text-decoration: none; color: #333; padding: 15px 10px; border: 1px solid transparent; border-radius: 8px; transition: 0.2s; text-align: center; }
.category-item:hover { border-color: #ee4d2d; transform: translateY(-3px); box-shadow: 0 3px 10px rgba(0,0,0,0.05); }
.category-icon { width: 60px; height: 60px; border-radius: 50%; margin-bottom: 10px; background: #f0f0f0; display: flex; align-items: center; justify-content: center; overflow: hidden; padding: 10px; }
.category-icon img { width: 100%; height: 100%; object-fit: contain; }
.category-name { font-size: 0.85rem; font-weight: 500; line-height: 1.3; }

</style>

<!-- BANNERS SECTION -->
<?php if (!empty($mainBanners) || !empty($subBanners)): ?>
<div class="home-banners">
    <?php if (!empty($mainBanners)): ?>
    <div class="banner-main" id="bannerSlider">
        <?php foreach ($mainBanners as $index => $banner): ?>
            <a href="<?php echo htmlspecialchars($banner['link']); ?>">
                <img src="<?php echo htmlspecialchars($banner['image_url']); ?>" 
                     alt="Banner <?php echo $index + 1; ?>" 
                     class="banner-slide <?php echo $index === 0 ? 'active' : ''; ?>"
                     data-index="<?php echo $index; ?>">
            </a>
        <?php
        endforeach; ?>
        
        <?php if (count($mainBanners) > 1): ?>
        <div class="banner-dots">
            <?php foreach ($mainBanners as $index => $banner): ?>
                <div class="dot <?php echo $index === 0 ? 'active' : ''; ?>" data-slide="<?php echo $index; ?>"></div>
            <?php
            endforeach; ?>
        </div>
        <?php
        endif; ?>
    </div>
    <?php
    endif; ?>
    
    <?php if (!empty($subBanners)): ?>
    <div class="banner-sub">
        <?php
        // Hiển thị tối đa 2 banner phụ
        $displaySubBanners = array_slice($subBanners, 0, 2);
        foreach ($displaySubBanners as $sub):
?>
            <a href="<?php echo htmlspecialchars($sub['link']); ?>">
                <img src="<?php echo htmlspecialchars($sub['image_url']); ?>" alt="Phụ">
            </a>
        <?php
        endforeach; ?>
    </div>
    <?php
    endif; ?>
</div>

<script>
// Logic cho Slider
document.addEventListener('DOMContentLoaded', function() {
    const slides = document.querySelectorAll('.banner-slide');
    const dots = document.querySelectorAll('.dot');
    let currentSlide = 0;
    const totalSlides = slides.length;
    let slideInterval;

    if(totalSlides <= 1) return;

    function showSlide(index) {
        slides.forEach(s => s.classList.remove('active'));
        dots.forEach(d => d.classList.remove('active'));
        
        slides[index].classList.add('active');
        dots[index].classList.add('active');
        currentSlide = index;
    }

    function nextSlide() {
        let next = (currentSlide + 1) % totalSlides;
        showSlide(next);
    }

    function startSlider() {
        slideInterval = setInterval(nextSlide, 3000); // Đổi ảnh sau mỗi 3 giây
    }

    function resetSlider() {
        clearInterval(slideInterval);
        startSlider();
    }

    // Gắn sự kiện click cho các dấu chấm
    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => {
            showSlide(index);
            resetSlider();
        });
    });

    startSlider();
});
</script>
<?php
endif; ?>

<!-- CATEGORIES GRID -->
<div class="category-section">
    <div class="category-title">Danh Mục</div>
    <div class="category-grid">
        <a href="/DoHuyAn/Product" class="category-item">
            <div class="category-icon" style="background: #fff3ef; border: 1.5px solid #ffd0c5;">
                <i class="fa-solid fa-border-all" style="color:#ee4d2d; font-size: 22px;"></i>
            </div>
            <div class="category-name" style="color:#ee4d2d; font-weight:700;">Tất cả sản phẩm</div>
        </a>
        <?php foreach ($categories as $cat): ?>
            <a href="/DoHuyAn/Product?category_id=<?php echo $cat->id; ?>" class="category-item">
                <div class="category-icon">
                    <?php if (!empty($cat->icon_url)): ?>
                        <img src="<?php echo htmlspecialchars($cat->icon_url); ?>" alt="<?php echo htmlspecialchars($cat->name); ?>">
                    <?php
    else: ?>
                        <i class="fa-solid fa-list" style="color:#aaa; font-size: 20px;"></i>
                    <?php
    endif; ?>
                </div>
                <div class="category-name"><?php echo htmlspecialchars($cat->name); ?></div>
            </a>
        <?php
endforeach; ?>
    </div>
</div>

<div class="page-header" style="margin-top: 40px;">
    <h2><i class="fa-solid fa-fire" style="color:#ee4d2d"></i> Gợi Ý Hôm Nay</h2>
    <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
    <a href="/DoHuyAn/Product/add" class="btn-add">
        <i class="fa-solid fa-plus"></i> Thêm sản phẩm
    </a>
    <?php
endif; ?>
</div>

<div class="product-grid" id="product-list">
    <!-- JS FETCH API sẽ đắp toàn bộ HTML sản phẩm vào đây, thay cho vong lặp PHP -->
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const token = localStorage.getItem('jwtToken');
    if (!token) {
        alert("Vui lòng đăng nhập để xem danh sách sản phẩm!");
        window.location.href = '/DoHuyAn/Auth/login';
        return;
    }

    const urlParams = new URLSearchParams(window.location.search);
    let apiEndpoint = '/DoHuyAn/api/index.php?controller=product';
    if(urlParams.get('category_id')) apiEndpoint += '&category_id=' + urlParams.get('category_id');
    if(urlParams.get('keyword')) apiEndpoint += '&keyword=' + urlParams.get('keyword');

    fetch(apiEndpoint, {
        method: 'GET',
        headers: {
            'Authorization': 'Bearer ' + token,
            'Content-Type': 'application/json'
        }
    })
    .then(response => {
        if (!response.ok) {
            if (response.status === 401 || response.status === 403) {
                alert("Phiên đăng nhập hết hạn hoặc không hợp lệ. Vui lòng đăng nhập lại.");
                localStorage.removeItem('jwtToken');
                window.location.href = '/DoHuyAn/Auth/login';
                throw new Error("Unauthorized");
            }
            throw new Error("HTTP error " + response.status);
        }
        return response.json();
    })
    .then(data => {
        const productList = document.getElementById('product-list');
        productList.innerHTML = '';
        
        let products = data;
        if (data.data !== undefined) {
             products = data.data;
        }

        if (products && products.length > 0) {
            products.forEach(product => {
                let badgeHtml = '';
                if (product.discount_percent && product.discount_percent > 0) {
                    badgeHtml = `<span class="badge-sale">-${product.discount_percent}%</span>`;
                } else {
                    badgeHtml = `<span class="badge-sale" style="background:transparent; color:#ee4d2d; border:1px solid #ee4d2d">Mới</span>`;
                }

                let imgHtml = '';
                if (product.image) {
                    imgHtml = `<img src="${product.image}" alt="${product.name}" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                               <div class="no-img-placeholder" style="display:none; width:100%; height:100%; align-items:center; justify-content:center;"><i class="fa-solid fa-image"></i></div>`;
                } else {
                    imgHtml = `<div class="no-img-placeholder"><i class="fa-solid fa-image"></i></div>`;
                }

                let priceHtml = '';
                if (product.discount_percent && product.discount_percent > 0) {
                    let discountedPrice = product.price * (1 - product.discount_percent / 100);
                    priceHtml = `<span style="text-decoration: line-through; color: #999; font-size: 0.8rem; margin-right: 5px; font-weight: normal;">
                                    ₫${new Intl.NumberFormat('vi-VN').format(product.price)}
                                 </span>
                                 ₫${new Intl.NumberFormat('vi-VN').format(discountedPrice)}`;
                } else {
                    priceHtml = `₫${new Intl.NumberFormat('vi-VN').format(product.price)}`;
                }

                // Kiểm tra role admin từ JWT (không cần $_SESSION nữa)
                let adminHtml = '';
                const jwtPayload = getJwtPayload(token);
                if (jwtPayload && jwtPayload.data && jwtPayload.data.role === 'admin') {
                    adminHtml = `
                        <a href="/DoHuyAn/Product/edit/${product.id}" class="btn-action btn-edit"><i class="fa-solid fa-pen"></i></a>
                        <a href="/DoHuyAn/Product/delete/${product.id}" class="btn-action btn-del" onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?');"><i class="fa-solid fa-trash"></i></a>
                    `;
                }

                productList.innerHTML += `
                    <div class="product-card">
                        ${badgeHtml}
                        <div class="product-img-wrap">
                            ${imgHtml}
                        </div>
                        <div class="product-info">
                            <a href="/DoHuyAn/Product/show/${product.id}" class="product-name">${product.name}</a>
                            <div class="product-cat">
                                <i class="fa-solid fa-tag" style="margin-right:3px;color:#ee4d2d;font-size:.7rem"></i>
                                ${product.category_name || 'Chưa phân loại'}
                            </div>
                            <div class="product-price">
                                ${priceHtml}
                            </div>
                            <div class="product-actions">
                                <a href="/DoHuyAn/Product/buyNow/${product.id}" class="btn-action btn-cart" title="Mua Ngay">Mua ngay</a>
                                <a href="/DoHuyAn/Product/addToCart/${product.id}" class="btn-action" style="flex:0; padding:6px 12px; background:#fff; color:#ee4d2d; border-color:#ee4d2d;" title="Thêm vào giỏ">
                                    <i class="fa-solid fa-cart-plus"></i>
                                </a>
                                ${adminHtml}
                            </div>
                        </div>
                    </div>
                `;
            });
        } else {
            productList.innerHTML = `
                <div class="empty-state" style="grid-column:1/-1">
                    <i class="fa-solid fa-box-open"></i>
                    <p>Chưa có sản phẩm nào. <a href="/DoHuyAn/Product/add" style="color:#ee4d2d">Thêm ngay!</a></p>
                </div>
            `;
        }
    })
    .catch(error => {
        console.error('Lỗi khi tải dữ liệu lấy JWT Fetch:', error);
    });
});
</script>

<?php include 'app/views/shares/footer.php'; ?>