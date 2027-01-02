<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2805 {
public static function run($l0, $l1) {
$l2 = 1;
$l3 = $l0 & 255;
if ((($l3 === 44))) { goto B1; }
if ((($l3 === ($l1 & 255)))) { goto B1; }
$l2 = ((int)((($l0 & 255) < 33))) & (((namespace\__shru64(4294977024, ($l0 & 255))) & 0xFFFFFFFF));
B1:
return $l2;
}
}
