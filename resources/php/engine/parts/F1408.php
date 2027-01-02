<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1408 {
public static function run($l0) {
$l1 = (($l0 + 4294967248) & 0xFFFFFFFF) & 255;
if ((($l1 < 10))) { goto B0; }
if (((((($l0 + 4294967231) & 0xFFFFFFFF) & 255) < 6))) { goto B4; }
$s0 = ((((($l0 + 4294967199) & 0xFFFFFFFF) & 255) < 6)) ? ((($l0 & 255) + 4294967209) & 0xFFFFFFFF) : 4294967295;
return $s0;
B4:
$l1 = (($l0 & 255) + 4294967241) & 0xFFFFFFFF;
B0:
return $l1;
}
}
