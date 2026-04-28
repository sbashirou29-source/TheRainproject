<form method="POST" enctype="multipart/form-data" action="Dashboard.php?page=listedproperty" class="row g-3">
    <div class="col-md-4">
        <label class="form-label fw-bold">Property Title *</label>
        <input type="text" name="title" class="form-control" placeholder="e.g. 5 Bedroom Duplex" required>
    </div>
    <div class="col-md-4">
        <label class="form-label fw-bold">Property Type</label>
        <input type="text" name="type" class="form-control" placeholder="e.g. Duplex, Studio">
    </div>
    <div class="col-md-4">
        <label class="form-label fw-bold">Category *</label>
        <select name="category" class="form-select" required>
            <option value="House">House</option>
            <option value="Apartment">Apartment</option>
            <option value="Land">Land</option>
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label fw-bold">Bedrooms</label>
        <input type="number" name="bedrooms" class="form-control" value="0">
    </div>
    <div class="col-md-3">
        <label class="form-label fw-bold">Town *</label>
        <input type="text" name="town" class="form-control" required>
    </div>
    <div class="col-md-3">
        <label class="form-label fw-bold">Region *</label>
        <input type="text" name="region" class="form-control" required>
    </div>
    <div class="col-md-3">
        <label class="form-label fw-bold">Quarter *</label>
        <input type="text" name="quarter" class="form-control" required>
    </div>
    <div class="col-md-4">
        <label class="form-label fw-bold">Price (XAF) *</label>
        <input type="number" name="price_fr" class="form-control" required>
    </div>
    <div class="col-md-4">
        <label class="form-label fw-bold">Land Unit</label>
        <input type="text" name="land_unit" class="form-control" placeholder="e.g. 500 sqm">
    </div>
    <div class="col-12">
        <label class="form-label fw-bold">Property Description</label>
        <textarea name="description" class="form-control" rows="4"></textarea>
    </div>
    <div class="col-12 mt-4">
        <h6 class="fw-bold border-bottom pb-2 mb-3 text-primary">Upload Gallery (Select up to 7 Images)</h6>
        <div class="row g-2">
            <?php for($k=1; $k<=7; $k++): ?>
            <div class="col-md-3">
                <label class="small text-muted">Image <?= $k ?></label>
                <input type="file" name="image<?= $k ?>" class="form-control form-control-sm" accept="image/*">
            </div>
            <?php endfor; ?>
        </div>
    </div>
    <div class="col-12 text-end mt-4 pt-3 border-top">
        <button type="submit" name="add_property" class="btn btn-success px-5 fw-bold shadow-sm">Publish Property</button>
    </div>
</form>