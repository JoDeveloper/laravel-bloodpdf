<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1497 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$l3 = (((1 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN))) ? $l1 : 1;
$l4 = -1;
$l5 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === $l3))) { goto B16; }
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l1 = $l4;
$l6 = $l0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === 0))) { goto B15; }
$t2 = namespace\__loadI32((($l6 + 8) & 0xFFFFFFFF));
$t3 = namespace\__loadI32((($l6 + 24) & 0xFFFFFFFF));
if (((($t2 >= 0x80000000 ? $t2 - 0x100000000 : $t2) <= ($t3 >= 0x80000000 ? $t3 - 0x100000000 : $t3)))) { goto B15; }
$l7 = (namespace\__loadI64($l6));
$l8 = ($l6 + 16) & 0xFFFFFFFF;
$l9 = (namespace\__loadI64($l8));
namespace\__storeI64($l6, $l9);
$l10 = (namespace\__loadI64($l6 + 8));
$l11 = (namespace\__loadI64($l8 + 8));
namespace\__storeI64($l6 + 8, $l11);
namespace\__storeI64($l8, $l7);
namespace\__storeI64($l8 + 8, $l10);
namespace\__storeI64($l2 + 8, $l11);
namespace\__storeI64($l2, $l9);
$l1 = (\is_int($v64 = $l1 + 1) ? $v64 : namespace\__add64($l1, 1));
$l6 = ($l6 + 4294967280) & 0xFFFFFFFF;
continue 1;
}
B16:
return;
B15:
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l0 = ($l0 + 16) & 0xFFFFFFFF;
continue 1;
}
}
}
