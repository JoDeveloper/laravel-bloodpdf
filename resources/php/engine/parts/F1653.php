<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1653 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l6 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
namespace\__zero24($l6 + 216);
$l7 = ($l0 + 3024) & 0xFFFFFFFF;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = $l8 & 255;
if ((($l9 > 1))) { goto B25; }
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l11 = $l10 & 255;
if ((($l11 > 1))) { goto B24; }
$l12 = $l3;
$l13 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === 0))) { goto B37; }
$t3 = namespace\__loadI328U((($l13 + 48) & 0xFFFFFFFF));
if (((((int)(($l11 === 1))) ^ $t3) & 1)) { goto B42; }
$l14 = (namespace\f365(1221952, $l13));
$l15 = (namespace\__loadI64((($l13 + 16) & 0xFFFFFFFF)));
$t7 = namespace\__loadI64((($l13 + 8) & 0xFFFFFFFF));
$l16 = (int)(($l15 < -6917529027641081856));
$l15 = ($l16) ? (((($l15 >> 56) & 255)) & 31) : $t7;
$l17 = (int)(($l15 !== 4));
if (($l17)) { goto B49; }
if (((((int)(($l9 === 0))) === ($l14 & 1)))) { goto B48; }
$t10 = namespace\__loadI32($l13);
if ((((namespace\__loadI32((($l16) ? $l13 : $t10))) === 1953394534))) { goto B48; }
goto B42;
B49:
if (((((int)(($l9 === 0))) ^ $l14) & 1)) { goto B42; }
B48:
namespace\__copy($__bloodpdfEngineM, ($l6 + 112) & 0xFFFFFFFF, $l4, 104);
if ((($l9 === 0))) { goto B70; }
$l18 = (namespace\__loadF64($l0 + 2808));
namespace\__storeF64($l6 + 112, $l18);
namespace\__storeF64($l6 + 152, $l18 * (0.5));
B70:
$l14 = ($l13 + 24) & 0xFFFFFFFF;
if (((F1654::run(($l6 + 216) & 0xFFFFFFFF, $l13, $l14)) & 1)) { goto B42; }
if ((($l15 === 16))) { goto B84; }
if ((($l15 !== 10))) { goto B83; }
$t20 = namespace\__loadI32($l13);
if (((namespace\f21(($l16) ? $l13 : $t20, 1059663, 10)))) { goto B83; }
goto B82;
B84:
$t23 = namespace\__loadI32($l13);
if ((((namespace\f21(($l16) ? $l13 : $t23, 1059215, 16)) === 0))) { goto B82; }
B83:
$t26 = F1655::run($l0, $l1, $l13, $l14, ($l6 + 112) & 0xFFFFFFFF);
if ((($l9 === 0))) { goto B42; }
if (($l17)) { goto B42; }
$t29 = namespace\__loadI32($l13);
if ((((namespace\__loadI32((($l16) ? $l13 : $t29))) !== 1953394534))) { goto B42; }
namespace\__storeF64($l0 + 2808, (namespace\__loadF64($l6 + 112)));
goto B42;
B82:
$t33 = namespace\__loadI32($l0 + 3028);
F1656::run($l5, $l7, $l13, $l14, ($l6 + 112) & 0xFFFFFFFF, $t33);
B42:
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
$l13 = ($l13 + 56) & 0xFFFFFFFF;
continue 1;
}
B37:
$l10 = ($l10 + 1) & 0xFFFFFFFF;
continue 1;
}
B25:
namespace\__copy($__bloodpdfEngineM, ($l6 + 8) & 0xFFFFFFFF, $l4, 104);
$l18 = (namespace\__loadF64($l0 + 2808));
namespace\__storeF64($l6 + 8, $l18);
namespace\__storeF64($l6 + 48, $l18 * (0.5));
$l12 = 1;
$l15 = (namespace\__loadI64($l6 + 224));
$l11 = (namespace\__loadI32($l6 + 216));
$l13 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l12 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B136; }
$t38 = namespace\__loadI32($l0 + 3028);
F1656::run($l5, $l7, $l13, ($l13 + 24) & 0xFFFFFFFF, ($l6 + 8) & 0xFFFFFFFF, $t38);
$l12 = (\is_int($v64 = $l12 + 2) ? $v64 : namespace\__add64($l12, 2));
$l13 = ($l13 + 48) & 0xFFFFFFFF;
continue 1;
}
B136:
$t39 = namespace\__loadI64($l6 + 232);
namespace\f325($l11, $l15, $t39);
F1657::run($l0);
$__bloodpdfEngineG0 = ($l6 + 240) & 0xFFFFFFFF;
return;
B24:
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 1;
}
}
}
