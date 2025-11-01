<!-- Adding auction item to the database-->
<section class="right">
	<h2>Add Your Auction</h2>
	<!-- form with required field to insert new deals-->
	<form action="additem" method="POST" enctype="multipart/form-data">
		<!--  generatinhg 8 random unique number for item lot number-->
		
		<label>Artist Name</label>
		<input type="text" name="artistname" required />
		<label>Production Year</label>
		<input type="date" name="productionyear" required/>
		<label>Subject Classification</label>
		<select name="classify">
			<option value="landscape">landscape</option>
			<option value="seascape">seascape</option>
			<option value="portrait">portrait</option>
			<option value="figure">figure</option>
			<option value="still life">still life</option>
			<option value="nude">nude</option>
			<option value="animal">animal</option>
			<option value="abstract">abstract</option>
			<option value="others">Others</option>
		</select>
		<label>Item Description</label>
		<textarea name="description"></textarea>
		<label>Auction Date</label>
		<input type="date" name="auctiondate">
		<label>Estimate Price</label>
		<input type="text" name="estimateprice">
		<label>Category</label>
		<select name="categoryid">
			<!--fetching category id -->
			<?php
				foreach ($accords as $note) {
					echo '<option value="' . $note['category_id'] . '">' . $note['name'] . '</option>';
				}
			?>
		</select>
		<label>Medium Used</label>
		<select name="medium">
			<option value="pencil">Pencil</option>
			<option value="ink">Ink</option>
			<option value="charcoal">Charcoal</option>
			<option value="oil">Oil</option>
			<option value="acrylic">Acrylic</option>
			<option value="water color">Water Colour</option>
			<option value="Bronze">Bronze</option>
			<option value="Marble">Marble</option>
			<option value="Pewter">Pewter</option>
			<option value="Oak">Oak</option>
			<option value="Beach">Beach</option>
			<option value="Pine">Pine</option>
			<option value="Willow">Willow</option>
			
			<option value="others">Others</option>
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
		<!-- default value for every auction item added by user which need to approve by admin-->
		<input type="hidden" name="status" value="hide">
		<!-- <input type="hidden" name="usersid" value="<?php
		foreach ($susu as $ausers) {
					echo $ausers['id'];
				}
		?>
		"> -->
		<label>Image</label>
		<!-- upload images -->
		<input type="file" name="image[]" multiple id="file" />
		<input type="submit" name="submit" value="Add Item" />
	</form>
</section>