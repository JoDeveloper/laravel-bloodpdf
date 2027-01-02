<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F77 {
public static function run($l0) {
$l2 = 0;
$l1 = 1;
if ((($l0 === 173))) { goto B3; }
if ((($l0 === 847))) { goto B3; }
if ((($l0 === 1564))) { goto B3; }
if ((($l0 === 65279))) { goto B3; }
if ((((($l0 + 4294959008) & 0xFFFFFFFF) < 10))) { goto B3; }
$l2 = ($l0 + 4294959093) & 0xFFFFFFFF;
if ((($l2 >= 36))) { goto B2; }
$l1 = 1;
if (((((((namespace\__shru64(66571993119, $l2)) & 0xFFFFFFFF)) & 1) === 0))) { goto B2; }
B3:
$s0 = $l1;
return $s0;
B2:
return (int)((($l0 & 4294967280) === 65024));
}
}
