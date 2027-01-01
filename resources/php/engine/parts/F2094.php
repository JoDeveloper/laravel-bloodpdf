<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2094 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
if ((($l1 > 32))) { goto B13; }
$l2 = ($l1 + 1) & 0xFFFFFFFF;
$l3 = (namespace\__loadI64($l0 + 8));
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 !== $l3))) { goto B22; }
$s0 = 0;
return $s0;
B22:
$l5 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l1 = ((namespace\__loadI32($l0)) + (((($l4 & 0xFFFFFFFF)) << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l6 = ($l1 + 104) & 0xFFFFFFFF;
$l7 = (namespace\__loadI64($l6));
$l4 = 0;
$l8 = ($l1 + 96) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 !== $l7))) { goto B38; }
$l4 = $l5;
continue 2;
B38:
$t6 = namespace\__loadI64($l6);
if ((!(($l4 ^ \PHP_INT_MIN) < ($t6 ^ \PHP_INT_MIN)))) { goto B45; }
$l9 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l10 = ((namespace\__loadI32($l8)) + (namespace\__mul32((($l4 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$l1 = (namespace\__loadI328U($l10));
$t10 = ($l1 + 4294967274) & 0xFFFFFFFF;
if ($t10 === 0) { goto B51; } elseif ($t10 === 1) { goto B51; } elseif ($t10 === 2) { goto B51; } elseif ($t10 === 3) { goto B13; } else { goto B50; }
B51:
$t11 = namespace\__loadI64($l10 + 16);
$l4 = (\is_int($v64 = $t11 + 1) ? $v64 : namespace\__add64($t11, 1));
$l1 = 4294967216;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = ($l1 + 80) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
if ((($l4 === 0))) { goto B44; }
$l11 = 1;
if (((F2094::run(((namespace\__loadI32($l10 + 8)) + $l1) & 0xFFFFFFFF, $l2)) & 1)) { goto B12; }
continue 1;
}
B50:
$l4 = $l9;
if ((((($l1 + 4294967290) & 0xFFFFFFFF) >= 2))) { continue 1; }
$t17 = namespace\__loadI64($l10 + 24);
$l4 = (\is_int($v64 = $t17 + 1) ? $v64 : namespace\__add64($t17, 1));
$l1 = 4294967216;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = ($l1 + 80) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
if ((($l4 === 0))) { goto B44; }
$l11 = 1;
if (((F2094::run(((namespace\__loadI32($l10 + 16)) + $l1) & 0xFFFFFFFF, $l2)) & 1)) { goto B12; }
continue 1;
}
B45:
namespace\f48(1040800566, 22);
namespace\__trap();
B44:
$l4 = $l9;
continue 1;
}
break;
}
B13:
$l11 = 1;
B12:
return $l11;
}
}
