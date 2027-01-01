<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F849 {
public static function run($l0, $l1, $l2, $l3) {
if (((($l0 & 255) !== 1))) { goto B0; }
$l0 = 0;
if (((($l2 & 255) !== 1))) { goto B4; }
if (((($l1 & 16777215) !== ($l3 & 16777215)))) { goto B4; }
$l0 = (int)((($l1 ^ $l3) < 16777216));
B4:
$s0 = $l0;
return $s0;
B0:
return $l2 ^ 1;
}
}
