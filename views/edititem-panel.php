<!-- Adding auction item to the database-->
<?php
require 'security.php';?>
<section class="right">
	<h2>Edit Your Auction</h2>
	<!-- form with required field to insert new deals-->
	<form action="edititem" method="POST" enctype="multipart/form-data">
		<!--  generatinhg 8 random unique number for item lot number-->
		<input type="hidden" name="itemlotnumber" value="<?php echo $pact['itemlotnumber']; ?>"/>
		<label>Artist Name</label>
		<input type="text" name="artistname" value="<?php echo $pact['artistname'];?>" required />
		<label>Production Year</label>
		<input type="date" name="productionyear" value="<?php echo $pact['productionyear'];?>"
		required/>
		
		<label>Item Description</label>
		<textarea name="description"><?php echo $pact['description'];?></textarea>
		<label>Auction Date</label>
		<input type="date" name="auctiondate" value="<?php echo $pact['auctiondate'];?>"/>
		<label>Estimate Price</label>
		<input type="text" name="estimateprice" value="<?php echo $pact['estimateprice'];?>"/>
		<label>Category</label>
		<select name="categoryid">
			<!--fetching category id -->
			<?php
			
			foreach ($accords as $note) {
				if ($pact['categoryid'] == $note['category_id']) {
					echo '<option selected="selected" value="' . $note['category_id'] . '">' . $note['name'] . '</option>';
				}
				else {
					echo '<option value="' . $note['category_id'] . '">' . $note['name'] . '</option>';
				}
			}
			?>
		</select>
		
		
		<label>Framed
			<ul class="css">
				<li><input type="radio" name="framed" value="Yes" checked="">YES</li>
				<li><input type="radio" name="framed" value="No">NO</li>
			</ul>
		</label>
		
		<label>Image Dimension</label>
		<select name="dimension">
			<option value="12.5 x 12.5 cm">12.5 x 12.5 cm</option>
			<option value="17.5 x 17.5 cm">17.5 x 17.5 cm</option>
			<option value="20 x 20 cm">120 x 20 cm</option>
			<option value="25 x 20 cm">25 x 20 cm</option>
			<option value="25 x 25 cm">25 x 25 cm</option>
			<option value="30 x 30 cm">30 x 30 cm</option>
			<option value="35 x 25 cm">35 x 25 cm</option>
			<option value="40 x 30 cm">40 x 30 cm</option>
			<option value="40 x 25 cm">40 x 25 cm</option>
			<option value="45 x 15 cm">45 x 15 cm</option>
			<option value="50 x 30 cm">50 x 30 cm</option>
			<option value="50 x 40 cm">50 x 40 cm</option>
		</select>
		
		<label>Select Type of Image<br>
			<ul class="css">
				<li><div class="css"><input type="checkbox" name="type" value="Black and White">Black and White</div></li>
				<li><div class="css"><input type="checkbox" name="type" value="Colour" checked="">Colour</div></li>
			</ul>
		</label>
		
		<style type="text/css">
			.css{
				display: flex;
				flex-direction: row;
			}
			.css li{
				list-style-type: none;
			}
		</style>
		
		
		<label>Image</label>
		<!-- upload images -->
		<input type="file" name="image[]" multiple id="file" />
		<input type="submit" name="submit" value="Edit Item" />
	</form>
</section>