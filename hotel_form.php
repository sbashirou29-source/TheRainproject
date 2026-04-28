<form id="hotelFormData" method="POST" enctype="multipart/form-data" action="update-booking.php">
    <input type="hidden" name="action" value="add">

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="name" class="form-label">Hotel Name *</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>
        <div class="col-md-6 mb-3">
            <label for="location" class="form-label">Location</label>
            <input type="text" class="form-control" id="location" name="location" value="Bamenda, Cameroon">
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="price_night" class="form-label">Price Per Night (FCFA) *</label>
            <input type="number" class="form-control" id="price_night" name="price_night" step="0.01" required>
        </div>
        <div class="col-md-6 mb-3">
            <label for="price_day" class="form-label">Price Per Day (FCFA) *</label>
            <input type="number" class="form-control" id="price_day" name="price_day" step="0.01" required>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3 mb-3">
            <label for="img1" class="form-label">Image 1 *</label>
            <input type="file" class="form-control" id="img1" name="img1" accept="image/*" required>
        </div>
        <div class="col-md-3 mb-3">
            <label for="img2" class="form-label">Image 2</label>
            <input type="file" class="form-control" id="img2" name="img2" accept="image/*">
        </div>
        <div class="col-md-3 mb-3">
            <label for="img3" class="form-label">Image 3</label>
            <input type="file" class="form-control" id="img3" name="img3" accept="image/*">
        </div>
        <div class="col-md-3 mb-3">
            <label for="img4" class="form-label">Image 4</label>
            <input type="file" class="form-control" id="img4" name="img4" accept="image/*">
        </div>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn" style="background-color: var(--brand); color: white;">
            <i class="fas fa-save me-2"></i>Save Hotel
        </button>
    </div>
</form>