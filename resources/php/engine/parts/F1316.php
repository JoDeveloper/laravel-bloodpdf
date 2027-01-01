<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1316 {
public static function run($l0, $l1) {
$l2 = 688;
if (((($l1 & 255) < 64))) { goto B3; }
if (((namespace\__s32((namespace\__s8_32($l1 & 255))) < namespace\__s32(64)))) { goto B2; }
$l1 = ($l1 + 4294967232) & 0xFFFFFFFF;
$l2 = 696;
B3:
$s0 = ((namespace\__shru64((namespace\__loadI64((($l0 + $l2) & 0xFFFFFFFF))), ($l1 & 255))) & 0xFFFFFFFF);
return $s0;
B2:
F47::run(1602890015, 15);
namespace\__trap();
}
}
