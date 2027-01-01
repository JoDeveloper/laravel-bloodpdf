<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1513 {
public static function run($l0, $l1) {
$l2 = 1;
$l3 = $l0 & 255;
if ((($l3 === 0))) { goto B1; }
if ((($l3 === 5))) { goto B1; }
$l3 = $l0 & 255;
$l2 = (int)(($l3 === 6));
if (($l1 & 1)) { goto B1; }
if ((($l3 === 6))) { goto B1; }
$l2 = (int)((($l0 & 6) === 2));
B1:
return $l2;
}
}
