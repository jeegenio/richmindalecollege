<?php
$page_title = "Student Yearbook";

$root_path = '../';

include_once $root_path . 'layout/header.vw';

?>

<div class="content">
	<div>
		<div class="section-title">
			Richmindale Yearbooks
		</div>

		<div class="YB-index-container">
			<div class="YB-student-profile">
				<a href="2018-2019/KG2.php"><img src="<?php echo ($root_path) ?>images/album19.png" class="YB-student-pic" alt="Richmindale Logo" width="118" height="150" /></a>
				<p class="YB-student-names"> 2018-2019 </p>
				<br />
			</div>
			<div class="YB-student-profile">
				<a href="2019-2020/KG2.php"><img src="<?php echo ($root_path) ?>images/album20.png" class="YB-student-pic" alt="Richmindale Logo" width="118" height="150" /></a>
				<p class="YB-student-names"> 2019-2020 </p>
				<br />
			</div>
			<div class="YB-student-profile">
				<a href="2020-2021/KG2.php"><img src="<?php echo ($root_path) ?>images/album21.png" class="YB-student-pic" alt="Richmindale Logo" width="118" height="150" /></a>
				<p class="YB-student-names"> 2020-2021 </p>
				<br />
			</div>

			<div class="YB-student-profile">
				<a href="2021-2022/KG2.php"><img src="<?php echo ($root_path) ?>images/album22.png" class="YB-student-pic" alt="Richmindale Logo" width="118" height="150" /></a>
				<p class="YB-student-names"> 2021-2022 </p>
				<br />
			</div>
			<div class="YB-student-profile">
				<a href="2022-2023/KG2.php"><img src="<?php echo ($root_path) ?>images/album23.png" class="YB-student-pic" alt="Richmindale Logo" width="118" height="150" /></a>
				<p class="YB-student-names"> 2022-2023 </p>
				<br />
			</div>
		</div>

	</div>

</div>


<?php

include_once $root_path . 'layout/footer.vw';

?>