<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1303 {
public static function run($l0, $l1) {
$l2 = 0;
$l2 = 0;
$t0 = (($l1 & 255) + 4294967295) & 0xFFFFFFFF;
if ($t0 === 0) { goto B5; } elseif ($t0 === 1) { goto B4; } else { goto B3; }
B5:
$s0 = (int)(((namespace\__loadI64((($l0 + 312) & 0xFFFFFFFF))) !== 0));
return $s0;
B4:
if ((((namespace\__loadI64((($l0 + 336) & 0xFFFFFFFF))) === 0))) { goto B13; }
$s0 = 1;
return $s0;
B13:
$l2 = (int)(((namespace\__loadI64((($l0 + 312) & 0xFFFFFFFF))) !== 0));
B3:
return $l2;
}
}
