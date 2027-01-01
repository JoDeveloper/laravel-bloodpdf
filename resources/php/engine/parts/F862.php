<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F862 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
if ((($l1 !== $l3))) { goto B12; }
$l4 = 1;
if ((((1 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B16; }
$t2 = ($l1 & 0xFFFFFFFF);
if ($t2 === 0) { goto B11; } elseif ($t2 === 1) { goto B19; } else { goto B11; }
B19:
$t3 = namespace\__loadI328U($l0);
$t4 = namespace\__loadI328U($l2);
$s0 = (int)(($t3 === $t4));
return $s0;
B16:
if ((($l1 === 0))) { goto B11; }
$l4 = $l0;
$l5 = $l2;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = (\is_int($v64 = $l3 + 128) ? $v64 : namespace\__add64($l3, 128));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B35; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = (\is_int($v64 = $l3 + 32) ? $v64 : namespace\__add64($l3, 32));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B41; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = (\is_int($v64 = $l3 + 16) ? $v64 : namespace\__add64($l3, 16));
if (((($l1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B45; }
$l7 = 0;
$l3 = 16;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B54; }
$t10 = namespace\__loadI328U((($l4 + $l8) & 0xFFFFFFFF));
$t11 = namespace\__loadI328U((($l5 + $l8) & 0xFFFFFFFF));
$l7 = $l7 | ((int)(($t10 !== $t11)));
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 1;
}
B54:
$l4 = ($l4 + 16) & 0xFFFFFFFF;
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$l3 = $l6;
if (((($l7 & 255) === 0))) { continue 1; }
goto B12;
}
B45:
$l6 = 8;
$l9 = $l3 | 8;
if (((($l1 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B76; }
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B81; }
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$t15 = namespace\__loadI328U($l4);
$t16 = namespace\__loadI328U($l5);
$l8 = $l8 | ((int)(($t15 !== $t16)));
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
B81:
$l3 = $l9;
if (($l8 & 255)) { goto B12; }
B76:
$l6 = 4;
$l9 = (\is_int($v64 = $l3 + 4) ? $v64 : namespace\__add64($l3, 4));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B101; }
$l9 = $l3;
goto B100;
B101:
$l5 = ($l3 & 0xFFFFFFFF);
$l4 = ($l2 + $l5) & 0xFFFFFFFF;
$l5 = ($l0 + $l5) & 0xFFFFFFFF;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B112; }
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$t20 = namespace\__loadI328U($l5);
$t21 = namespace\__loadI328U($l4);
$l8 = $l8 | ((int)(($t20 !== $t21)));
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
B112:
if (($l8 & 255)) { goto B12; }
B100:
$l3 = (\is_int($v64 = $l1 - $l9) ? $v64 : namespace\__sub64($l1, $l9));
$l3 = ((($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN))) ? 0 : $l3;
$l4 = ($l9 & 0xFFFFFFFF);
$l5 = ($l0 + $l4) & 0xFFFFFFFF;
$l8 = ($l2 + $l4) & 0xFFFFFFFF;
$l4 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B11; }
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l7 = (namespace\__loadI328U($l8));
$l10 = (namespace\__loadI328U($l5));
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l8 = ($l8 + 1) & 0xFFFFFFFF;
if ((($l10 === $l7))) { continue 1; }
goto B12;
}
B41:
$l7 = 0;
$l3 = 32;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B154; }
$t28 = namespace\__loadI328U((($l4 + $l8) & 0xFFFFFFFF));
$t29 = namespace\__loadI328U((($l5 + $l8) & 0xFFFFFFFF));
$l7 = $l7 | ((int)(($t28 !== $t29)));
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 1;
}
B154:
$l4 = ($l4 + 32) & 0xFFFFFFFF;
$l5 = ($l5 + 32) & 0xFFFFFFFF;
$l3 = $l6;
if (((($l7 & 255) === 0))) { continue 1; }
goto B12;
}
B35:
$l7 = 0;
$l3 = 32;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 !== 0))) { goto B180; }
$l10 = 0;
$l8 = 32;
$l3 = 32;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 !== 0))) { goto B188; }
$l11 = 0;
$l8 = 64;
$l3 = 32;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 !== 0))) { goto B196; }
$l12 = 0;
$l8 = 96;
$l3 = 32;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B202; }
$t35 = namespace\__loadI328U((($l4 + $l8) & 0xFFFFFFFF));
$t36 = namespace\__loadI328U((($l5 + $l8) & 0xFFFFFFFF));
$l12 = $l12 | ((int)(($t35 !== $t36)));
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 1;
}
B202:
$l4 = ($l4 + 128) & 0xFFFFFFFF;
$l5 = ($l5 + 128) & 0xFFFFFFFF;
$l3 = $l6;
if ((((((($l10 | $l7) | $l11) | $l12) & 255) === 0))) { continue 4; }
goto B12;
B196:
$t38 = namespace\__loadI328U((($l4 + $l8) & 0xFFFFFFFF));
$t39 = namespace\__loadI328U((($l5 + $l8) & 0xFFFFFFFF));
$l11 = $l11 | ((int)(($t38 !== $t39)));
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 1;
}
B188:
$t40 = namespace\__loadI328U((($l4 + $l8) & 0xFFFFFFFF));
$t41 = namespace\__loadI328U((($l5 + $l8) & 0xFFFFFFFF));
$l10 = $l10 | ((int)(($t40 !== $t41)));
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 1;
}
B180:
$t42 = namespace\__loadI328U((($l4 + $l8) & 0xFFFFFFFF));
$t43 = namespace\__loadI328U((($l5 + $l8) & 0xFFFFFFFF));
$l7 = $l7 | ((int)(($t42 !== $t43)));
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 1;
}
break;
}
B12:
$l4 = 0;
B11:
return $l4;
}
}
