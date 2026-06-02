<?php
$rental = App\Models\Rental::find('6a058282beb86321a40ae202');
echo $rental ? $rental->status : 'null';
