<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1778 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$t0 = namespace\__loadI64($l2 + 736);
$l6 = (namespace\__loadI32($l0 + 84));
if ((!(($l6 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B17; }
$l7 = 0;
if ((($l4 > 255))) { goto B24; }
$l6 = ((namespace\__loadI32($l2 + 728)) + ((($l6 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((F164::run($l6)) & 1)) { goto B24; }
if ((((namespace\__loadI64((($l6 + 1816) & 0xFFFFFFFF))) !== 0))) { goto B24; }
if ((((namespace\__loadF64($l6 + 2784)) > (0.0)))) { goto B24; }
$l8 = (namespace\__loadF64($l0));
$l9 = (namespace\__loadF64($l1));
$t13 = namespace\__loadF64($l1 + 16);
$l10 = $l9 + $t13;
if (((((int)(($l8 < $l10))) === 0))) { goto B38; }
$t15 = namespace\__loadF64($l0 + 16);
if (((((int)((($l8 + $t15) > $l9))) === 0))) { goto B38; }
$l8 = (namespace\__loadF64($l0 + 8));
$l11 = (namespace\__loadF64($l1 + 8));
$t19 = namespace\__loadF64($l1 + 24);
if (((((int)(($l8 < ($l11 + $t19)))) === 0))) { goto B38; }
$t21 = namespace\__loadF64($l0 + 24);
if (((($l8 + $t21) > $l11))) { goto B24; }
B38:
$l6 = ($l2 + 2776) & 0xFFFFFFFF;
$l12 = (namespace\__loadF64($l1 + 8));
$t24 = namespace\__loadF64($l1 + 24);
$l13 = $l12 + $t24;
$l14 = (namespace\__loadI6416U($l0 + 104));
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === $l15))) { goto B69; }
$t27 = namespace\__loadI6432U($l0 + 100);
F1224::run(($l5 + 48) & 0xFFFFFFFF, $l6, (\is_int($v64 = $l15 + $t27) ? $v64 : namespace\__add64($l15, $t27)));
$l16 = (namespace\__loadI3216U($l5 + 78));
F137::run(($l5 + 28) & 0xFFFFFFFF, $l6, $l16);
$l17 = (namespace\__loadF32($l5 + 28));
F137::run(($l5 + 8) & 0xFFFFFFFF, $l6, $l16);
$l16 = (namespace\__loadI3216U($l5 + 16));
$l11 = $l17;
$l8 = (F110::run($l3, $l16, $l11));
$l18 = (namespace\__loadF64($l5 + 48));
if (((((int)((($l18 - $l8) < $l13))) === 0))) { goto B87; }
$t34 = F111::run($l3, $l16, $l11);
if (((((int)((($l18 - $t34) > $l12))) === 0))) { goto B87; }
$l8 = (namespace\__loadF32($l5 + 56));
if (((((int)((($l8 - $l11) < $l10))) === 0))) { goto B87; }
$t38 = namespace\__loadF32($l5 + 60);
if ((((($l8 + $t38) + $l11) > $l9))) { goto B24; }
B87:
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
continue 1;
}
B69:
$l16 = ($l4 + 1) & 0xFFFFFFFF;
$t40 = namespace\__loadI64($l0 + 40);
$l15 = (\is_int($v64 = $t40 + 1) ? $v64 : namespace\__add64($t40, 1));
$l6 = 4294967184;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l15 = (\is_int($v64 = $l15 + -1) ? $v64 : namespace\__add64($l15, -1));
if (((((int)(($l15 === 0))) === 0))) { goto B113; }
$l7 = 1;
goto B24;
B113:
$t42 = namespace\__loadI32($l0 + 32);
$l6 = ($l6 + 112) & 0xFFFFFFFF;
if (((F1778::run(($t42 + $l6) & 0xFFFFFFFF, $l1, $l2, $l3, $l16)) & 1)) { continue 1; }
break;
}
B24:
$__bloodpdfEngineG0 = ($l5 + 80) & 0xFFFFFFFF;
$s0 = $l7;
return $s0;
B17:
namespace\f48(680515104, 1);
namespace\__trap();
}
}
