<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1624 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l11 = ($__bloodpdfEngineG0 - 512) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
$l12 = (namespace\__loadI328U((($l2 + 3051) & 0xFFFFFFFF)));
if (($addr = $l2 + 176) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l13 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l2 + 600) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l14 = (\ord($__bloodpdfEngineM[$addr]));
$l15 = 0;
if ((($l7 === 4294967295))) { goto B34; }
if ((!(($l7 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B34; }
$l15 = (int)(((namespace\__loadI64((((($l9 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 200) & 0xFFFFFFFF))) !== 0));
B34:
$l16 = $l14 | $l13;
if ((($l12 | $l16) & 255)) { goto B44; }
if ((($l15 === 0))) { goto B43; }
B44:
$l17 = ($l2 + 184) & 0xFFFFFFFF;
$l18 = ($l2 + 608) & 0xFFFFFFFF;
$l19 = ($l9 + ((($l7 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l20 = ((($l11 + 160) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
$l21 = ($l11 + 64) & 0xFFFFFFFF;
$l22 = ((($l11 + 224) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
$l23 = (namespace\__loadI64($l1 + 40));
$l24 = 0;
$l25 = (int)(($l6 === 4294967295));
$l26 = $l12 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l23 === 0))) { goto B43; }
$l12 = ((namespace\__loadI32($l1 + 32)) + $l24) & 0xFFFFFFFF;
$t12 = ((namespace\__loadI328U((($l12 + 106) & 0xFFFFFFFF))) + 4294967286) & 0xFFFFFFFF;
if ($t12 === 0) { goto B68; } elseif ($t12 === 1) { goto B67; } else { goto B66; }
B68:
F1624::run($l0, $l12, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10);
goto B66;
B67:
if (((namespace\__loadI328U((($l12 + 107) & 0xFFFFFFFF))) & 4)) { goto B66; }
$t15 = namespace\__loadI64($l8 + 264);
$l27 = (namespace\__loadI32((($l12 + 84) & 0xFFFFFFFF)));
if ((!(($l27 ^ \PHP_INT_MIN) < ($t15 ^ \PHP_INT_MIN)))) { goto B42; }
$l27 = ((namespace\__loadI32($l8 + 256)) + ((($l27 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l27 + 3065)))) { goto B66; }
if (($l25)) { goto B91; }
$l28 = (namespace\__loadI32((($l12 + 92) & 0xFFFFFFFF)));
if ((($l28 === 4294967295))) { goto B66; }
if ((!(($l28 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B66; }
$l28 = ($l9 + ((($l28 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI32($l28 + 672)) <= $l5))) { goto B66; }
if ((((namespace\__loadI32($l28 + 668)) >= $l6))) { goto B66; }
B91:
F1625::run(($l11 + 480) & 0xFFFFFFFF, $l12);
$l29 = (namespace\__loadF64($l11 + 496));
if ((($l29 <= (0.0)))) { goto B66; }
$l30 = (namespace\__loadF64($l11 + 504));
if ((($l30 <= (0.0)))) { goto B66; }
$l12 = (namespace\__loadI328U($l27 + 3103));
F1626::run(($l11 + 416) & 0xFFFFFFFF, ($l27 + 760) & 0xFFFFFFFF, $l29, $l30);
namespace\__storeI64($l11 + 408, (namespace\__loadI64($l11 + 504)));
namespace\__storeI64($l11 + 400, (namespace\__loadI64($l11 + 496)));
namespace\__storeI64($l11 + 392, (namespace\__loadI64($l11 + 488)));
namespace\__storeI64($l11 + 384, (namespace\__loadI64($l11 + 480)));
namespace\__copy($__bloodpdfEngineM, ($l11 + 320) & 0xFFFFFFFF, ($l11 + 416) & 0xFFFFFFFF, 64);
$l28 = (F1495::run(($l11 + 416) & 0xFFFFFFFF));
if (($l12)) { goto B131; }
if (($l28 & 1)) { goto B131; }
$l29 = (F1627::run(($l27 + 2720) & 0xFFFFFFFF));
$l30 = (F1627::run(($l27 + 2752) & 0xFFFFFFFF));
$l31 = (F1627::run(($l27 + 2768) & 0xFFFFFFFF));
$l32 = (F1627::run(($l27 + 2736) & 0xFFFFFFFF));
namespace\__storeF64($l11 + 312, $l31);
namespace\__storeF64($l11 + 304, $l30);
namespace\__storeF64($l11 + 296, $l32);
namespace\__storeF64($l11 + 288, $l29);
F1628::run(($l11 + 384) & 0xFFFFFFFF, ($l11 + 480) & 0xFFFFFFFF, ($l11 + 288) & 0xFFFFFFFF);
F1405::run(($l11 + 320) & 0xFFFFFFFF, ($l11 + 416) & 0xFFFFFFFF, ($l11 + 288) & 0xFFFFFFFF);
B131:
if ((($l26 === 0))) { goto B151; }
$t46 = namespace\__loadI32($l2 + 3048);
F1629::run($l0, ($l11 + 384) & 0xFFFFFFFF, ($l11 + 320) & 0xFFFFFFFF, $t46);
B151:
if (((($l16 & 255) === 0))) { goto B157; }
F1012::run($l0, ($l11 + 384) & 0xFFFFFFFF, ($l11 + 320) & 0xFFFFFFFF);
if (((($l14 & 255) === 0))) { goto B161; }
namespace\__storeI64($l22, 0);
namespace\__storeI64($l22 + 8, 0);
namespace\__zero24($l11 + 232);
namespace\__storeI64($l11 + 224, 0);
namespace\__copy($__bloodpdfEngineM, ($l11 + 8) & 0xFFFFFFFF, $l18, 72);
F1630::run(($l11 + 8) & 0xFFFFFFFF);
namespace\__storeI64($l11 + 264, -4647714812233515008);
namespace\__storeI64($l11 + 256, -4647714812233515008);
F1631::run($l0, $l3, ($l11 + 224) & 0xFFFFFFFF, ($l11 + 8) & 0xFFFFFFFF);
B161:
if (((($l13 & 255) === 0))) { goto B176; }
namespace\__storeI64($l20, 0);
namespace\__storeI64($l20 + 8, 0);
namespace\__zero24($l11 + 168);
namespace\__storeI64($l11 + 160, 0);
namespace\__copy($__bloodpdfEngineM, ($l11 + 8) & 0xFFFFFFFF, $l17, 152);
F1630::run($l21);
namespace\__storeI64($l11 + 200, -4647714812233515008);
namespace\__storeI64($l11 + 192, -4647714812233515008);
F1632::run($l0, $l3, ($l11 + 160) & 0xFFFFFFFF, ($l11 + 8) & 0xFFFFFFFF);
B176:
F1482::run($l0);
B157:
if ((($l15 === 0))) { goto B66; }
F1619::run($l0, $l19, $l4, ($l11 + 384) & 0xFFFFFFFF, ($l11 + 320) & 0xFFFFFFFF, $l2);
B66:
$l23 = (\is_int($v64 = $l23 + -1) ? $v64 : namespace\__add64($l23, -1));
$l24 = ($l24 + 112) & 0xFFFFFFFF;
continue 1;
}
B43:
$__bloodpdfEngineG0 = ($l11 + 512) & 0xFFFFFFFF;
return;
B42:
namespace\f48(1918862942, 98);
namespace\__trap();
}
}
