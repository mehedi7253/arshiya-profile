<!-- Dark Navy Corporate Footer -->
<footer style="background: var(--navy);" class="text-white pt-5 pb-3">
    <div class="container">
        <div class="row g-4 pb-4 border-bottom border-secondary">
            <div class="col-lg-4">
                <h4 class="fw-bold text-info">{{ $setting->company_name ?? 'Arshiya Technology' }}</h4>
                <p class="small text-secondary">{{ $setting->tagline ?? 'The Click of Confidence' }}</p>
                <p class="small text-light opacity-75">{{ $setting->mission }}</p>
            </div>
            <div class="col-6 col-lg-2">
                <h6 class="fw-bold text-info mb-3">Quick Links</h6>
                <ul class="list-unstyled small d-grid gap-2">
                    <li><a href="#home" class="text-light text-decoration-none">Home</a></li>
                    <li><a href="#about" class="text-light text-decoration-none">About Us</a></li>
                    <li><a href="#products" class="text-light text-decoration-none">Toners & IT Gear</a></li>
                    <li><a href="#clients" class="text-light text-decoration-none">Corporate Clients</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-3">
                <h6 class="fw-bold text-info mb-3">Product Lines</h6>
                <ul class="list-unstyled small d-grid gap-2 text-light opacity-75">
                    <li>ASTA Laser Toner Cartridges</li>
                    <li>OEM HP, Canon & Brother Toners</li>
                    <li>Corporate IT Peripherals</li>
                    <li>Networking & Office Supplies</li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h6 class="fw-bold text-info mb-3">Contact Us</h6>
                <p class="small mb-1"><i class="bi bi-telephone text-info me-2"></i> {{ $setting->phone }}</p>
                <p class="small mb-1"><i class="bi bi-envelope text-info me-2"></i> {{ $setting->email }}</p>
                <p class="small mb-3"><i class="bi bi-geo-alt text-info me-2"></i> {{ $setting->address }}</p>
                <a href="{{ $setting->daraz_url }}" target="_blank" class="btn btn-sm btn-warning fw-bold">Order on Daraz</a>
            </div>
        </div>
        <div class="text-center small text-secondary pt-3">
            &copy; {{ date('Y') }} {{ $setting->company_name ?? 'Arshiya Technology' }}. All Rights Reserved.
        </div>
    </div>
</footer>

<!-- Offcanvas RFQ Quote Drawer -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="rfqDrawer">
    <div class="offcanvas-header bg-dark text-white">
        <h5 class="offcanvas-title fw-bold"><i class="bi bi-file-earmark-text text-info me-2"></i>Corporate RFQ List</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column">
        <div id="rfqItemsList" class="mb-3 flex-grow-1 overflow-auto">
            <p class="text-muted small">No items added yet. Select products from the catalog.</p>
        </div>

        <form id="rfqForm" class="border-top pt-3">
            <h6 class="fw-bold mb-2">Company & Contact Info</h6>
            <input type="text" id="rfqCompany" class="form-control form-control-sm mb-2" placeholder="Company / Organization Name *" required>
            <input type="text" id="rfqPerson" class="form-control form-control-sm mb-2" placeholder="Contact Person *" required>
            <input type="text" id="rfqPhone" class="form-control form-control-sm mb-2" placeholder="Phone Number *" required>
            <input type="email" id="rfqEmail" class="form-control form-control-sm mb-2" placeholder="Email Address (Optional)">
            <textarea id="rfqNotes" class="form-control form-control-sm mb-3" rows="2" placeholder="Delivery notes or printer models..."></textarea>
            <button type="submit" class="btn btn-brand w-100">Submit Quotation Request</button>
        </form>
    </div>
</div>

@push('scripts')
<script>
    // Category Filter
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active', 'btn-dark'));
            btn.classList.add('active', 'btn-dark');
            const filter = btn.dataset.filter;
            document.querySelectorAll('.product-item').forEach(card => {
                card.style.display = (filter === 'all' || card.dataset.category === filter) ? 'block' : 'none';
            });
        });
    });

    // RFQ Cart & AJAX Submit to Laravel
    let rfqCart = [];
    const rfqBadge = document.getElementById('rfqBadge');
    const rfqList = document.getElementById('rfqItemsList');

    function renderRfq() {
        rfqBadge.textContent = rfqCart.length;
        if (!rfqCart.length) {
            rfqList.innerHTML = '<p class="text-muted small">No items added yet.</p>';
            return;
        }
        rfqList.innerHTML = rfqCart.map((item, idx) => `
            <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                <div>
                    <div class="fw-semibold small">${item.name}</div>
                    <small class="text-muted">SKU: ${item.sku} | Qty: ${item.qty}</small>
                </div>
                <button class="btn btn-sm btn-outline-danger" onclick="rfqCart.splice(${idx},1);renderRfq();">&times;</button>
            </div>
        `).join('');
    }

    document.querySelectorAll('.add-rfq-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const existing = rfqCart.find(i => i.sku === btn.dataset.sku);
            if (existing) existing.qty++;
            else rfqCart.push({ sku: btn.dataset.sku, name: btn.dataset.name, qty: 1 });
            renderRfq();
        });
    });

    document.getElementById('rfqForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        if (!rfqCart.length) return alert('অনুগ্রহ করে অন্তত ১টি প্রোডাক্ট কার্টে যুক্ত করুন।');

        const res = await fetch("{{ route('rfq.submit') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                company_name: document.getElementById('rfqCompany').value,
                contact_person: document.getElementById('rfqPerson').value,
                phone: document.getElementById('rfqPhone').value,
                email: document.getElementById('rfqEmail').value,
                notes: document.getElementById('rfqNotes').value,
                items: rfqCart
            })
        });

        const data = await res.json();
        if (data.success) {
            alert(data.message + ' (' + data.rfq_id + ')');
            rfqCart = [];
            renderRfq();
            e.target.reset();
        }
    });
</script>
@endpush
