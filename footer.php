<!-- footer.php - Footer untuk website perpustakaan digital -->
<footer class="footer">
    <div class="container">
        <div class="footer-content">
            <div class="footer-section">
                <h3>Perpustakaan Digital</h3>
                <p>Menyediakan layanan peminjaman buku secara online untuk memudahkan akses ilmu pengetahuan.</p>
            </div>
            
            <div class="footer-section">
                <h4>Kontak Kami</h4>
                <ul>
                    <li><i class="fas fa-map-marker-alt"></i> Jl. Pendidikan No. 123, Kota</li>
                    <li><i class="fas fa-phone"></i> (021) 1234-5678</li>
                    <li><i class="fas fa-envelope"></i> info@perpustakaandigital.com</li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4>Jam Operasional</h4>
                <ul>
                    <li>Senin - Jumat: 08.00 - 16.00</li>
                    <li>Sabtu: 08.00 - 12.00</li>
                    <li>Minggu: Tutup</li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4>Ikuti Kami</h4>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> Rohmat    </p>
            <p>Version 1.0</p>
        </div>
    </div>
</footer>

<style>
.footer {
    background: linear-gradient(135deg, #2c3e50, #1a252f);
    color: #ecf0f1;
    padding: 40px 0 20px 0;
    margin-top: 50px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.footer-content {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
    margin-bottom: 30px;
}

.footer-section h3 {
    font-size: 1.5rem;
    margin-bottom: 15px;
    color: #3498db;
}

.footer-section h4 {
    font-size: 1.2rem;
    margin-bottom: 15px;
    color: #3498db;
}

.footer-section p {
    line-height: 1.6;
    color: #bdc3c7;
}

.footer-section ul {
    list-style: none;
    padding: 0;
}

.footer-section ul li {
    margin-bottom: 10px;
    color: #bdc3c7;
}

.footer-section ul li i {
    margin-right: 10px;
    color: #3498db;
    width: 20px;
}

.social-links {
    display: flex;
    gap: 15px;
}

.social-links a {
    display: inline-block;
    width: 40px;
    height: 40px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    text-align: center;
    line-height: 40px;
    color: #ecf0f1;
    transition: all 0.3s ease;
}

.social-links a:hover {
    background: #3498db;
    transform: translateY(-3px);
}

.footer-bottom {
    text-align: center;
    padding-top: 20px;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
}

.footer-bottom p {
    color: #95a5a6;
    font-size: 0.9rem;
}

/* Responsive Design */
@media (max-width: 768px) {
    .footer-content {
        grid-template-columns: 1fr;
        text-align: center;
    }
    
    .footer-section ul li i {
        margin-right: 5px;
    }
    
    .social-links {
        justify-content: center;
    }
    
    .footer-bottom {
        flex-direction: column;
        text-align: center;
    }
}
</style>

<!-- Font Awesome untuk icons (jika belum ada di header) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<script>
// Optional: Script untuk footer
document.addEventListener('DOMContentLoaded', function() {
    // Auto update year jika perlu (sudah pakai PHP date)
    console.log('Footer loaded successfully');
});
</script>