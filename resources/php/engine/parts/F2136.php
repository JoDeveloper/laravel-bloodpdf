<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2136 {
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
if ((($l1 > 32))) { goto B12; }
$l2 = ($l1 + 1) & 0xFFFFFFFF;
$l3 = (namespace\__loadI64($l0 + 8));
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 !== $l3))) { goto B21; }
$s0 = 0;
return $s0;
B21:
$l5 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l6 = ((namespace\__loadI32($l0)) + (((($l4 & 0xFFFFFFFF)) << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l7 = (namespace\__loadI64($l6 + 104));
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 !== $l7))) { goto B35; }
$l4 = $l5;
continue 2;
B35:
$t6 = namespace\__loadI64($l6 + 104);
if ((!(($l4 ^ \PHP_INT_MIN) < ($t6 ^ \PHP_INT_MIN)))) { goto B42; }
$l8 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l9 = ((namespace\__loadI32($l6 + 96)) + (namespace\__mul32((($l4 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$l1 = (namespace\__loadI328U($l9));
$t10 = ($l1 + 4294967274) & 0xFFFFFFFF;
if ($t10 === 0) { goto B48; } elseif ($t10 === 1) { goto B48; } elseif ($t10 === 2) { goto B48; } elseif ($t10 === 3) { goto B12; } else { goto B47; }
B48:
$t11 = namespace\__loadI64($l9 + 16);
$l4 = (\is_int($v64 = $t11 + 1) ? $v64 : namespace\__add64($t11, 1));
$l1 = 4294967216;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = ($l1 + 80) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
if ((($l4 === 0))) { goto B41; }
$l10 = 1;
if (((F2136::run(((namespace\__loadI32($l9 + 8)) + $l1) & 0xFFFFFFFF, $l2)) & 1)) { goto B11; }
continue 1;
}
B47:
$l4 = $l8;
if ((((($l1 + 4294967290) & 0xFFFFFFFF) >= 2))) { continue 1; }
$t17 = namespace\__loadI64($l9 + 24);
$l4 = (\is_int($v64 = $t17 + 1) ? $v64 : namespace\__add64($t17, 1));
$l1 = 4294967216;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = ($l1 + 80) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
if ((($l4 === 0))) { goto B41; }
$l10 = 1;
if (((F2136::run(((namespace\__loadI32($l9 + 16)) + $l1) & 0xFFFFFFFF, $l2)) & 1)) { goto B11; }
continue 1;
}
B42:
namespace\f48(1040800566, 22);
namespace\__trap();
B41:
$l4 = $l8;
continue 1;
}
break;
}
B12:
$l10 = 1;
B11:
return $l10;
}
}
