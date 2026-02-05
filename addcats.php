<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- boot -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <!-- fontowesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- sweet alert -->
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <link rel="stylesheet" href="./css/roombook.css">
    <title> addcats</title>
</head>
<body>
    <div id="guestdetailpanel">
        <form action="" method="POST" class="guestdetailpanelform">
            <div class="head">
                <h3>Categories</h3>
                <i class="fa-solid fa-circle-xmark" onclick="adduserclose()"></i>
            </div>
            
               
            <div class="footer">
                <button class="btn btn-success" name="guestdetailsubmit">Submit</button>
            </div>
        </form>
    </div>
</body>
</html>




































<style>
    body {
    font-family: Arial, sans-serif;
    background-color: #f8f9fa; /* Light background for contrast */
    display: grid; /* Enable Grid */
    place-items: center; /* Center both vertically and horizontally */
    height: 100vh; /* Full viewport height */
    margin: 0; /* Remove default margin */
}

.card {
    /* Existing styles remain the same */
    margin: 0; /* Remove margin since it's centered */
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    background-color: #ffffff;
    max-width: 600px; /* Limit the card width */
}

/* Other existing styles remain the same */

</style>
<form id="roomCategoryForm" action="../home.php" method="POST" enctype="multipart/form-data">
				<div class="card">
					<div class="card-header">
						    Room Category Form
				  	</div>
					<div class="card-body">
							<input type="hidden" name="id">
							<div class="form-group">
								<label class="control-label">Room</label>
                                <select type="room" class="form-control" name="name" value="<?php echo $category_name; ?>" required>
                                 <option value=""></option>
                                 <option value="Single">Single</option>
                                 <option value="Smart">Smart</option>
                                 <option value="Suite">Suite</option>
                                </select>
							</div>
							<div class="form-group">
								<label class="control-label">Price</label>
								<input type="number" class="form-control text-right" name="price" step="any" required>
							</div>
							<div class="form-group">
                                <label for="" class="control-label">Image</label>
                                <input type="file" class="form-control" name="image" onchange="displayImg(this,$(this))" required>
                            </div>
                            <div class="form-group">
                                <img src="<?php echo isset($image) ? '../image'.$image : '' ?>" alt="" id="cimg" class="cimg">
                            </div>

					</div>
							
					<div class="card-footer">
						<div class="row">
							<div class="col-md-12">
								<button type="submit" class="btn btn-sm btn-primary col-sm-3 offset-md-3"> Save</button>
								<button class="btn btn-sm btn-default col-sm-3" type="button" onclick="closeForm()"> Cancel</button>
							</div>
						</div>
					</div>
				</div>
			</form>
		</div>
		<script>
              function closeForm() {
                window.location.href = 'room.php';
              }
            </script>
		<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $('#roomCategoryForm').on('submit', function(event) {
        event.preventDefault();  // Prevent the default form submission
        
        // Create a FormData object to send form data
        var formData = new FormData(this);
        
        $.ajax({
            url: $(this).attr('action'),  // The action URL (e.g., '../LAND/index.php')
            type: $(this).attr('method'), // The form method (POST)
            data: formData,
            processData: false, // Prevent jQuery from automatically transforming the data into a query string
            contentType: false, // Prevent jQuery from setting the content type
            success: function(response) {
                // Handle the successful response (e.g., display a message or update part of the page)
                alert('Category saved successfully!');

                $('#roomCategoryForm')[0].reset();  // This will clear all inputs
                
                // Optional: Clear the image preview as well
                $('#cimg').attr('src', ''); 
            },
            error: function(xhr, status, error) {
                // Handle the error (e.g., show an error message)
                alert('An error occurred while saving the category.');
            }
        });
    });
</script>

