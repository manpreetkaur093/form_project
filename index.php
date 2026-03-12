<?php $title = "Form Page"; require_once './includes/header.php'; ?>
<div class="container mt-5">
    <form method="post" action="receive.php">
        <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input name="email" required type="email" class="form-control" id="email">
        </div>
        <div class="mb-3">
            <label for="address" class="form-label">Address</label>
            <input name="address" required type="text" class="form-control" id="address">
        </div>
        <div class="mb-3">
            <label for="city" class="form-label">City</label>
            <input name="city" required type="text" class="form-control" id="city">
        </div>
        <div class="mb-3">
            <label for="province" class="form-label">Province</label>
            <select name="province" required class="form-select">
                <option value="" disabled selected>Select Province</option>
                <option>Alberta</option>
                <option>British Columbia</option>
                <option>Manitoba</option>
                <option>New Brunswick</option>
                <option>Newfoundland and Labrador</option>
                <option>Northwest Territories</option>
                <option>Nova Scotia</option>
                <option>Nunavut</option>
                <option>Ontario</option>
                <option>Prince Edward Island</option>
                <option>Quebec</option>
                <option>Saskatchewan</option>
                <option>Yukon</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="area_code" class="form-label">Area Code</label>
            <input name="area_code" required type="text" class="form-control" id="area_code">
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
    <div class="row justify-content-center mt-3">
        <div class="col-8">
            <a href="viewrecords.php" class="btn btn-info w-100">View Records</a>
        </div>
    </div>
</div>
<?php require_once './includes/footer.php'; ?>
