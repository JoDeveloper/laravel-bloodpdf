<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1608 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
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
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0.0;
$l11 = ($__bloodpdfEngineG0 - 400) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
$l12 = (namespace\__loadF64($l4 + 24));
if (((namespace\__loadI328U($l3 + 48)))) { goto B34; }
if (((((namespace\__loadI328U($l3 + 49)) & 1) === 0))) { goto B33; }
B34:
$l13 = \unpack('q', \pack('e', $l12))[1];
goto B32;
B33:
$l14 = (namespace\__loadI32($l3 + 40));
F906::run(($l11 + 8) & 0xFFFFFFFF, ($l1 + 2496) & 0xFFFFFFFF, $l14);
$l13 = (namespace\__loadI64($l11 + 24));
namespace\__storeI64($l11 + 48, $l13);
namespace\__storeI64($l11 + 40, (namespace\__loadI64($l11 + 16)));
namespace\__storeI64($l11 + 32, (namespace\__loadI64($l11 + 8)));
$l15 = (namespace\__loadI64($l1 + 2648));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B63; }
$l16 = (namespace\__loadI32($l1 + 2640));
$l17 = ($l16 + ((($l14 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t12 = namespace\__loadI328U($l17 + 27);
$l18 = (F1232::run(($l11 + 32) & 0xFFFFFFFF, $t12));
if ((($l13 < 1))) { goto B74; }
namespace\f64(($l11 + 32) & 0xFFFFFFFF);
B74:
$l19 = 0;
$l13 = 0;
if (($l18 & 1)) { goto B31; }
$l20 = (namespace\__loadI64($l1 + 736));
$l18 = (namespace\__loadI32($l3 + 44));
$l21 = $l18;
if ((!(($l21 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B62; }
$l19 = 0;
$l13 = 0;
$l22 = (namespace\__loadI32($l1 + 728));
$l23 = ($l22 + ((($l18 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($l23 + 1512) & 0xFFFFFFFF))))) { goto B31; }
$t22 = namespace\__loadI64($l1 + 3160);
$l3 = (namespace\__loadI32($l4 + 88));
if ((!(($l3 ^ \PHP_INT_MIN) < ($t22 ^ \PHP_INT_MIN)))) { goto B61; }
$l3 = ((namespace\__loadI32($l1 + 3152)) + ((($l3 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l24 = (namespace\__loadF64($l3 + 32));
$l25 = (namespace\__loadF64($l3 + 48));
$l26 = (namespace\__loadF64($l3 + 64));
$l27 = (namespace\__loadF64($l3 + 80));
$l28 = (($l24 + $l25) + $l26) + $l27;
if (((((int)(($l12 > ($l6 + (0.01))))) === 0))) { goto B55; }
if (((namespace\__loadI328U($l23 + 336)))) { goto B55; }
$l29 = (namespace\__loadF64($l3 + 16));
$l30 = (namespace\__loadF64($l3));
$l31 = (namespace\__loadI328U($l4 + 106));
if ((($l31 === 5))) { goto B58; }
$l3 = ($l17 + 4) & 0xFFFFFFFF;
$l32 = ($l20 & 0xFFFFFFFF);
$l33 = (namespace\__loadI32($l1 + 2424));
$l19 = (namespace\__loadI64($l1 + 2432));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = (namespace\__loadI32($l3));
if ((($l3 === 4294967295))) { goto B58; }
$l13 = $l3;
if ((!(($l13 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B60; }
$l17 = ($l16 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l17 + 26)) !== 1))) { goto B142; }
$l34 = 0;
if ((!(($l13 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B148; }
$l34 = (namespace\__loadI32((($l33 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B148:
if ((($l34 >= $l32))) { goto B59; }
$l3 = ($l22 + ((($l34 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l3 + 3059)) === 20))) { goto B142; }
if (((((namespace\__loadI328U($l3 + 3060)) & 6) === 2))) { goto B142; }
if (((F1590::run($l3)) & 1)) { goto B57; }
B142:
$l3 = ($l17 + 8) & 0xFFFFFFFF;
continue 1;
}
B63:
namespace\f48(286511853, 22);
namespace\__trap();
B62:
namespace\f48(286511853, 34);
namespace\__trap();
B61:
namespace\f48(286511853, 52);
namespace\__trap();
B60:
namespace\f48(1079181287, 14);
namespace\__trap();
B59:
namespace\f48(1079181287, 23);
namespace\__trap();
B58:
$l13 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
if ((($l13 === 0))) { goto B56; }
$l19 = (namespace\__loadI64($l8));
$l8 = ($l8 + 8) & 0xFFFFFFFF;
if ((($l19 === $l7))) { continue 1; }
break;
}
B57:
$l19 = 0;
$l13 = 0;
goto B31;
B56:
$l35 = $l28;
$l29 = ($l6 - $l30) - $l29;
if ((($l28 > $l29))) { goto B205; }
$l35 = $l28;
if ((($l29 != $l29))) { goto B205; }
if ((($l28 == $l29))) { goto B212; }
$l35 = $l29;
goto B205;
B212:
$l35 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l29))[1]) & (\unpack('q', \pack('e', $l28))[1]))))[1];
B205:
if ((($l31 !== 4))) { goto B225; }
$l3 = (namespace\__loadI32($l4 + 84));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B224; }
$l17 = ($l22 + ((($l3 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l16 = (namespace\__loadI328U($l17 + 3094));
if ((($l16 > 1))) { goto B232; }
if (((namespace\__loadI328U($l17 + 3095)))) { goto B55; }
B232:
$l30 = $l35 - $l28;
$l34 = ($l1 + 3024) & 0xFFFFFFFF;
$l10 = ($l20 & 0xFFFFFFFF);
$l19 = (namespace\__loadI64($l4 + 40));
$l13 = 0;
$l2 = (int)(($l16 < 2));
$l5 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = namespace\__mul32((($l13 & 0xFFFFFFFF)), 112);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l19 === $l13))) { goto B253; }
$l14 = ((namespace\__loadI32($l4 + 32)) + $l8) & 0xFFFFFFFF;
$l3 = (namespace\__loadI32((($l14 + 84) & 0xFFFFFFFF)));
if ((($l3 >= $l10))) { goto B223; }
$l3 = ($l22 + ((($l3 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($l2)) { goto B265; }
$l14 = (namespace\__loadI328U((($l3 + 2064) & 0xFFFFFFFF)));
if ((($l14 === 2))) { goto B220; }
if ((($l14 !== 3))) { goto B272; }
if ((((namespace\__loadF64((($l3 + 2056) & 0xFFFFFFFF))) != (0.0)))) { goto B220; }
B272:
if ((($l14 !== 1))) { goto B279; }
if ((((namespace\__loadF64($l3 + 2048)) == (0.0)))) { goto B220; }
B279:
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l8 = ($l8 + 112) & 0xFFFFFFFF;
continue 1;
B265:
break;
}
$t80 = namespace\__loadI32((($l14 + 88) & 0xFFFFFFFF));
F537::run(($l11 + 184) & 0xFFFFFFFF, $t80, $l34);
$t81 = namespace\__loadF64($l14 + 24);
$t82 = namespace\__loadF64($l11 + 184);
$t83 = namespace\__loadF64($l11 + 200);
$l29 = ($t81 + $t82) + $t83;
$t84 = namespace\__loadI328U($l17 + 3097);
$t85 = namespace\__loadI328U($l3 + 3098);
$t87 = (((F673::run($t84, $t85)) & 255) + 4294967293) & 0xFFFFFFFF;
if ($t87 === 0) { goto B300; } elseif ($t87 === 1) { goto B298; } elseif ($t87 === 2) { goto B300; } elseif ($t87 === 3) { goto B299; } else { goto B298; }
B300:
$l29 = $l30;
goto B298;
B299:
$l29 = ($l30 + $l29) * (0.5);
B298:
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
if ((($l5 > $l29))) { continue 1; }
if ((($l29 != $l29))) { continue 1; }
$l5 = (($l5 == $l29)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l29))[1]) & (\unpack('q', \pack('e', $l5))[1]))))[1]) : $l29;
continue 1;
B253:
break;
}
if ((($l16 > 1))) { goto B55; }
$l5 = $l28 + $l5;
if ((($l12 < $l5))) { goto B55; }
if ((($l5 != $l5))) { goto B55; }
if ((($l12 == $l5))) { goto B329; }
$l12 = $l5;
goto B55;
B329:
$l12 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) | (\unpack('q', \pack('e', $l12))[1]))))[1];
goto B55;
B225:
if ((($l31 !== 5))) { goto B55; }
if (((namespace\__loadI328U($l23 + 3101)))) { goto B55; }
if (((namespace\__loadI328U($l23 + 3102)))) { goto B55; }
$l3 = (namespace\__loadI32($l1 + 4900));
if ((($l3 > 2))) { goto B55; }
$l12 = (namespace\__loadF64($l4 + 16));
F1169::run(($l11 + 184) & 0xFFFFFFFF, $l1);
namespace\__storeI32($l1 + 4900, ($l3 + 1) & 0xFFFFFFFF);
namespace\__storeI64($l1 + 4832, 0);
$l4 = (namespace\__loadI32($l1 + 4908));
namespace\__storeI32($l1 + 4908, $l14);
namespace\__storeF64($l11 + 64, $l35);
namespace\__storeI64($l11 + 56, 1);
F566::run(($l11 + 72) & 0xFFFFFFFF, $l1, $l2, $l14, $l5, $l6, $l10, 1, $l12, ($l11 + 56) & 0xFFFFFFFF);
$l3 = (namespace\__loadI32($l1 + 4900));
$l8 = ($l3 + 4294967295) & 0xFFFFFFFF;
if ((($l8 > $l3))) { goto B222; }
namespace\__storeI32($l1 + 4908, $l4);
namespace\__storeI32($l1 + 4900, $l8);
$l3 = (namespace\__loadI32($l11 + 160));
$t106 = namespace\__loadI32($l11 + 104);
$t107 = namespace\__loadI64($l11 + 112);
$t108 = namespace\__loadI64($l11 + 120);
namespace\f442($t106, $t107, $t108);
$t109 = namespace\__loadI64($l1 + 3160);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t109 ^ \PHP_INT_MIN)))) { goto B221; }
$l3 = ((namespace\__loadI32($l1 + 3152)) + ((($l3 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l12 = (namespace\__loadF64($l3 + 80));
$l5 = (namespace\__loadF64($l3 + 48));
F1180::run($l1, ($l11 + 184) & 0xFFFFFFFF);
$t114 = namespace\__loadI32($l11 + 296);
$t115 = namespace\__loadI64($l11 + 304);
$t116 = namespace\__loadI64($l11 + 312);
F1170::run($t114, $t115, $t116);
$t117 = namespace\__loadF64($l1 + 4832);
$l12 = $l12 + ($l5 + $t117);
$l20 = (namespace\__loadI64($l1 + 736));
goto B55;
B224:
namespace\f48(323352079, 1);
namespace\__trap();
B223:
namespace\f48(323352079, 64);
namespace\__trap();
B222:
namespace\f45(280633038, 38);
namespace\__trap();
B221:
namespace\f48(280633038, 47);
namespace\__trap();
B220:
$l12 = 0.0;
B55:
if ((!(($l21 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B30; }
$t121 = F1161::run(((namespace\__loadI32($l1 + 728)) + ((($l18 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l12 - $l28, $l6, $l24, $l25, $l26, $l27);
$l13 = \unpack('q', \pack('e', ($l28 + $t121)))[1];
B32:
$l19 = 1;
B31:
namespace\__storeI64($l0, $l19);
namespace\__storeI64($l0 + 8, $l13);
$__bloodpdfEngineG0 = ($l11 + 400) & 0xFFFFFFFF;
return;
B30:
namespace\f48(286511853, 167);
namespace\__trap();
}
}
