	<nav class="ts-sidebar">
    <ul class="ts-sidebar-menu">

        <li class="ts-label">Main</li>
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Dashboard</a></li>

        <li>
            <a href="#"><i class="fa fa-files-o"></i> Brands</a>
            <ul>
                <li><a href="create-brand.php">Create Brand</a></li>
                <li><a href="manage-brands.php">Manage Brands</a></li>
            </ul>
        </li>

        <li>
            <a href="#"><i class="fa fa-car"></i> Vehicles</a>
            <ul>
                <li><a href="post-avehical.php">Post a Vehicle</a></li>
                <li><a href="manage-vehicles.php">Manage Vehicles</a></li>
            </ul>
        </li>

        <li>
            <a href="#"><i class="fa fa-sitemap"></i> Bookings 
                <span id="bookingCount" class="badge badge-pill badge-danger" style="margin-left: 6px;">0</span>
            </a>
            <ul>
                <li><a href="new-bookings.php">New</a></li>
                <li><a href="confirmed-bookings.php">Confirmed</a></li>
                <li><a href="canceled-bookings.php">Canceled</a></li>
            </ul>
        </li>

        <li><a href="testimonials.php"><i class="fa fa-table"></i> Manage Testimonials</a></li>
        <li><a href="manage-conactusquery.php"><i class="fa fa-desktop"></i> Manage Contact Us Query</a></li>

        <li>
            <a href="reg-users.php"><i class="fa fa-users"></i> Reg Users 
                <span id="regularuserCount" class="badge badge-pill badge-danger" style="margin-left: 6px;">0</span>
            </a>
        </li>

        <li><a href="manage-pages.php"><i class="fa fa-files-o"></i> Manage Pages</a></li>
        <li><a href="update-contactinfo.php"><i class="fa fa-files-o"></i> Update Contact Info</a></li>
        <li><a href="manage-subscribers.php"><i class="fa fa-table"></i> Manage Subscribers</a></li>

        <li>
            <a href="#"><i class="fa fa-table"></i> Packages</a>
            <ul>
                <li><a href="add_package.php"><i class="fa fa-plus"></i> Add Package</a></li>
                <li><a href="manage-packages.php"><i class="fa fa-eye"></i> View Packages</a></li>
            </ul>
        </li>
      <li><a href="report.php"><i class="fa fa-bar-chart"></i> Report</a></li>


    </ul>
</nav>

		<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Include jQuery first -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- bokking count & Ajax update -->
<script type="text/javascript">
$(document).ready(function() {
    function pollBookingCount() {
        $.ajax({
            url: 'ajax/booking_count.php',
            method: 'GET',
            dataType: 'json'
        }).done(function(d) {
            console.log(d); // debug
            $('#bookingCount').text((d && d.count) ? d.count : 0);
        }).fail(function(err) {
            console.log('Ajax error', err);
        }).always(function() {
            setTimeout(pollBookingCount, 2000);
        });
    }
    pollBookingCount();
});
</script>

<!-- regular user count  -->
<script type="text/javascript">
$(document).ready(function() {
    function pollBookingCount() {
        $.ajax({
            url: 'ajax/regularuser_count.php',
            method: 'GET',
            dataType: 'json'
        }).done(function(d) {
            console.log(d); // debug
            $('#regularuserCount').text((d && d.count) ? d.count : 0);
        }).fail(function(err) {
            console.log('Ajax error', err);
        }).always(function() {
            setTimeout(pollBookingCount, 2000);
        });
    }
    pollBookingCount();
});
</script>

