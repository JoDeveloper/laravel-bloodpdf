<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1164 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
if ((($l3 === 0))) { goto B6; }
$l4 = ($l0 + 120) & 0xFFFFFFFF;
$l5 = (namespace\__loadI64($l0 + 128));
$l6 = ((($l3 ^ \PHP_INT_MIN) < (65535 ^ \PHP_INT_MIN))) ? $l3 : 65535;
$l3 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B14; }
$l7 = (namespace\__loadF32($l2));
namespace\__storeF32((namespace\f74($l4, 4, 3047990947)), $l7);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l2 = ($l2 + 4) & 0xFFFFFFFF;
continue 1;
}
B14:
$l2 = (namespace\f74(($l0 + 144) & 0xFFFFFFFF, 12, 3047990947));
namespace\__storeI6416($l2 + 8, $l6);
namespace\__storeI6432($l2 + 4, $l5);
namespace\__storeI32($l2, $l1);
B6:
}
}
