<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F127 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0.0;
$l42 = 0;
$l43 = 0;
$l44 = 0.0;
$l45 = 0;
$l46 = 0;
$l47 = 0.0;
$l48 = 0;
$l49 = 0;
$l50 = 0;
$l51 = 0;
$l52 = 0;
$l53 = 0;
$l54 = 0.0;
$l55 = 0.0;
$l56 = 0.0;
$l57 = 0.0;
$l58 = 0.0;
$l59 = 0.0;
$l60 = 0.0;
$l61 = 0;
$l62 = 0;
$l14 = ($__bloodpdfEngineG0 - 576) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l14;
namespace\__storeI64($l14 + 432, 0);
namespace\__storeI64($l14 + 440, 0);
namespace\__storeI64($l14 + 448, 0);
if (($addr = $l1 + 232) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l15 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l1 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l16 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((($l2 <= 13))) { goto B64; }
$l17 = (namespace\__loadI64($l0 + 32));
$l18 = ($l2 + 4294967282) & 0xFFFFFFFF;
$l19 = $l18;
if ((!(($l19 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B64; }
$l20 = $l4;
if ((($l4 <= (0.0)))) { goto B74; }
$l20 = (namespace\__fdiv((\floor((($l4 * (133.33333333333334)) + (5.0E-5)))), (100.0))) * (0.75);
B74:
$l21 = 0;
$l22 = (namespace\__loadI32($l0 + 24));
$l23 = ($l22 + ((($l18 * 1624) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t7 = namespace\__loadI3216U((($l23 + 768) & 0xFFFFFFFF));
$l24 = (F912::run($l4, $t7));
$l25 = ((int)(($l8 == (0.0)))) & ((int)((($l11 & 255) !== 1)));
if ((($l25 !== 1))) { goto B86; }
$l21 = (int)(((namespace\__loadI64((($l23 + 264) & 0xFFFFFFFF))) !== 0));
B86:
$l26 = (namespace\__loadI328U($l23 + 784));
$l27 = (namespace\__loadI64($l3 + 16));
$t13 = namespace\__loadI64($l3 + 8);
$l28 = (($l27 < -6917529027641081856)) ? (((($l27 >> 56) & 255)) & 31) : $t13;
$l29 = (F1303::run($l23, $l12));
if (((((((int)(($l9 == (0.0)))) & ($l29 ^ 4294967295)) & $l25) !== 1))) { goto B110; }
if ((($l28 === 0))) { goto B110; }
$l30 = (($l16 >> 13) & 2251799813685247);
$l31 = (namespace\__loadI64($l1 + 32));
if ((!(($l30 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B110; }
if ((namespace\__ltu64(8192, (namespace\__add64(($l16 & 8191), $l28))))) { goto B110; }
$t20 = namespace\__loadI32($l3);
$l32 = (($l27 < -6917529027641081856)) ? $l3 : $t20;
$l33 = ($l32 + 4294967295) & 0xFFFFFFFF;
$l34 = ($l23 + 1384) & 0xFFFFFFFF;
$l35 = ($l23 + 1376) & 0xFFFFFFFF;
$l36 = ($l23 + 1432) & 0xFFFFFFFF;
$l37 = ($l23 + 1424) & 0xFFFFFFFF;
$l38 = $l28;
$l39 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l38 !== 0))) { goto B136; }
$l39 = (namespace\__loadI64($l1 + 40));
$l40 = (namespace\__loadI32($l1 + 24));
$l41 = 0.0;
$l33 = ($l23 + 1384) & 0xFFFFFFFF;
$l25 = ($l23 + 1376) & 0xFFFFFFFF;
$l22 = namespace\__mul32((($l30 & 0xFFFFFFFF)), 24);
$l38 = $l28;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l38 === 0))) { goto B133; }
if ((!(($l30 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B106; }
$t26 = namespace\__loadI64($l33);
$l0 = (namespace\__loadI328U($l32));
$l19 = $l0;
if ((!(($l19 ^ \PHP_INT_MIN) < ($t26 ^ \PHP_INT_MIN)))) { goto B107; }
$t29 = namespace\__loadI32($l25);
$l11 = ($l0 << (1 & 31)) & 0xFFFFFFFF;
$l0 = (namespace\__loadI3216U((($t29 + $l11) & 0xFFFFFFFF)));
if ((($l39 !== 0))) { goto B164; }
namespace\__store24($l14 + 456, 0, $l31, $l40);
F1314::run(($l14 + 456) & 0xFFFFFFFF, $l31, $l31, 4178815051);
$l40 = (namespace\__loadI32($l14 + 456));
$l31 = (namespace\__loadI64($l14 + 464));
$l39 = (namespace\__loadI64($l14 + 472));
namespace\__store24($l1 + 24, $l39, $l31, $l40);
B164:
F1315::run(($l40 + $l22) & 0xFFFFFFFF, $l0);
$t35 = namespace\__loadI64($l23 + 384);
if ((!(($l19 ^ \PHP_INT_MIN) < ($t35 ^ \PHP_INT_MIN)))) { goto B108; }
$l38 = (\is_int($v64 = $l38 + -1) ? $v64 : namespace\__add64($l38, -1));
$l32 = ($l32 + 1) & 0xFFFFFFFF;
$t38 = namespace\__loadI3216U((((namespace\__loadI32($l23 + 376)) + $l11) & 0xFFFFFFFF));
$t39 = F1307::run($l23, $t38);
$l41 = $l41 + ($l8 + ($l24 * ((float)($t39 & 65535))));
continue 1;
}
B136:
$l42 = ($l33 + 1) & 0xFFFFFFFF;
$l40 = (namespace\__loadI328U($l42));
if (((((($l40 + 4294967169) & 0xFFFFFFFF) & 255) < 161))) { goto B110; }
$t42 = namespace\__loadI64($l34);
if ((!(($l40 ^ \PHP_INT_MIN) < ($t42 ^ \PHP_INT_MIN)))) { goto B103; }
if ((((namespace\__loadI3216U((((namespace\__loadI32($l35)) + (($l40 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))) === 0))) { goto B110; }
$l43 = (\is_int($v64 = $l39 + 1) ? $v64 : namespace\__add64($l39, 1));
if (((($l21 & ((int)((($l43 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN))))) !== 1))) { goto B208; }
if (((F1311::run($l23, $l40)) & 1)) { goto B110; }
B208:
if ((($l39 === 0))) { goto B216; }
if (((($l26 & 1) === 0))) { goto B216; }
$l33 = ((namespace\__loadI328U($l33)) + 4294967264) & 0xFFFFFFFF;
if (((($l33 & 255) !== $l33))) { goto B104; }
$l39 = namespace\__add64((namespace\__mul64(($l33 & 255), 95)), (((($l40 + 4294967264) & 0xFFFFFFFF)) & 255));
$t54 = namespace\__loadI64($l36);
if ((!(($l39 ^ \PHP_INT_MIN) < ($t54 ^ \PHP_INT_MIN)))) { goto B105; }
if (((namespace\__loadI3216U((((namespace\__loadI32($l37)) + (((($l39 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF))))) { goto B110; }
B216:
$l38 = (\is_int($v64 = $l38 + -1) ? $v64 : namespace\__add64($l38, -1));
$l33 = $l42;
$l39 = $l43;
continue 1;
}
B133:
$l38 = (namespace\__loadI64($l1 + 224));
$l19 = (\is_int($v64 = $l38 + $l28) ? $v64 : namespace\__add64($l38, $l28));
if (((($l19 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B109; }
namespace\__storeI64($l1 + 224, $l19);
$l40 = 0;
goto B63;
B110:
if (((((F1316::run($l3)) & 1) === 0))) { goto B102; }
F1317::run(($l14 + 408) & 0xFFFFFFFF, $l23, $l3, $l25, $l29);
$l4 = 0.0;
$l28 = (namespace\__loadI64($l14 + 416));
$l44 = 0.0;
if (((((int)(($l20 > (0.0)))) === 0))) { goto B257; }
$l44 = namespace\__fdiv(($l9 * (1000.0)), $l20);
$l4 = namespace\__fdiv(($l8 * (1000.0)), $l20);
B257:
$l23 = 0;
$l38 = 0;
$l11 = (int)(($l28 === 0));
if (($l11)) { goto B265; }
namespace\f78(($l14 + 24) & 0xFFFFFFFF, 0, 0, 0, 4, $l28, 0, 4178815051);
$l23 = (namespace\__loadI32($l14 + 24));
$l38 = (namespace\__loadI64($l14 + 40));
B265:
namespace\__store24($l14 + 384, $l38, 0, $l23);
namespace\__storeI64($l14 + 352, 0);
namespace\__storeI64($l14 + 360, 0);
namespace\__storeI64($l14 + 368, 0);
namespace\__storeI64($l14 + 328, 0);
namespace\__storeI64($l14 + 336, 0);
namespace\__storeI64($l14 + 344, 0);
$l42 = (namespace\__loadI32($l14 + 408));
$l45 = ($l11) ? 1299072 : $l42;
$l46 = ($l42 + 4294967268) & 0xFFFFFFFF;
$l21 = ($l42 + 28) & 0xFFFFFFFF;
$l34 = ($l42 + 50) & 0xFFFFFFFF;
$l47 = -(namespace\__f32($l4));
$l25 = (($l18 * 1624) & 0xFFFFFFFF);
$l22 = 0;
$l38 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0;
$l51 = 0;
$l52 = 0;
$l12 = 0;
$l53 = 0;
$l36 = 0;
$l37 = 0;
$l54 = 0.0;
$l41 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l35 = $l12 & $l26;
$l29 = 0;
$l55 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l39 = ((($l28 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN))) ? $l38 : $l28;
$l23 = namespace\__mul32((($l38 & 0xFFFFFFFF)), 28);
$l40 = ($l21 + $l23) & 0xFFFFFFFF;
$l11 = ($l34 + $l23) & 0xFFFFFFFF;
$l23 = ($l42 + $l23) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l39 === $l38))) { goto B327; }
$l38 = (\is_int($v64 = $l38 + 1) ? $v64 : namespace\__add64($l38, 1));
if ((((namespace\__loadI328U((($l23 + 22) & 0xFFFFFFFF))) === 0))) { goto B326; }
$l32 = ($l23 + 20) & 0xFFFFFFFF;
if (((namespace\__loadI3216U($l32)))) { goto B336; }
$t74 = namespace\__loadI32($l23);
F1318::run($l0, $t74);
B336:
$l33 = (namespace\__loadI32($l23));
if ((($l33 === 0))) { goto B344; }
if ((($l33 === 57344))) { goto B344; }
$t78 = namespace\__loadI64($l0 + 32);
if ((!(($l19 ^ \PHP_INT_MIN) < ($t78 ^ \PHP_INT_MIN)))) { goto B306; }
$t81 = F123::run(((namespace\__loadI32($l0 + 24)) + $l25) & 0xFFFFFFFF, 65535, $l33, 65535);
F1160::run($l1, $t81);
namespace\__storeF32((namespace\f74(($l14 + 384) & 0xFFFFFFFF, 4, 4178815051)), $l47);
if ((($l4 == (0.0)))) { goto B344; }
$l22 = 1;
B344:
$l32 = (namespace\__loadI3216U($l32));
if ((($l32 === 65535))) { goto B363; }
$t86 = namespace\__loadI64($l0 + 32);
if ((!(($l19 ^ \PHP_INT_MIN) < ($t86 ^ \PHP_INT_MIN)))) { goto B307; }
$l32 = (F123::run(((namespace\__loadI32($l0 + 24)) + $l25) & 0xFFFFFFFF, $l32, 0, 65535));
$l56 = (namespace\__loadF32((($l23 + 4) & 0xFFFFFFFF)));
namespace\__storeF32((namespace\f74(($l14 + 432) & 0xFFFFFFFF, 4, 4178815051)), namespace\__f32(($l20 * (namespace\__fdiv(($l54 + $l56), (1000.0))))));
$l56 = (namespace\__loadF32((($l23 + 8) & 0xFFFFFFFF)));
namespace\__storeF32((namespace\f74(($l14 + 432) & 0xFFFFFFFF, 4, 4178815051)), namespace\__f32(($l20 * (namespace\__fdiv($l56, (1000.0))))));
namespace\__storeF32((namespace\f74(($l14 + 432) & 0xFFFFFFFF, 4, 4178815051)), namespace\__f32((float)($l32 & 65535)));
B363:
$l40 = ($l40 + 28) & 0xFFFFFFFF;
$l11 = ($l11 + 28) & 0xFFFFFFFF;
$l23 = ($l23 + 28) & 0xFFFFFFFF;
continue 1;
}
B327:
namespace\__storeI328($l14 + 383, $l22);
if ((((namespace\__loadI64($l14 + 424)) === 0))) { goto B392; }
namespace\f85($l42);
B392:
if (((($l12 & 1) === 0))) { goto B101; }
$t98 = namespace\__loadI64($l0 + 32);
if ((!(($l19 ^ \PHP_INT_MIN) < ($t98 ^ \PHP_INT_MIN)))) { goto B310; }
$t100 = namespace\__loadI32($l0 + 24);
$l23 = (namespace\__loadI32($l14 + 352));
$l38 = (namespace\__loadI64($l14 + 360));
$t103 = F1319::run(($t100 + ((($l18 * 1624) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l1, ($l14 + 384) & 0xFFFFFFFF, $l52, $l51, $l50, $l49, $l48, $l55, (($l38 === 0)) ? 1299072 : $l23, $l38, $l29, 0.0, $l4, $l44, ($l14 + 383) & 0xFFFFFFFF);
if (((((int)(((namespace\__loadI64($l14 + 368)) === 0))) === 0))) { goto B100; }
goto B99;
B326:
$l57 = 0.0;
if (((($l35 & 1) === 0))) { goto B415; }
if (((namespace\__s32((namespace\__s8_32($l36 & 255))) > namespace\__s32(4294967295)))) { goto B418; }
$t108 = namespace\__loadI328S($l23 + 27);
if (((($t108 >= 0x80000000 ? $t108 - 0x100000000 : $t108) > namespace\__s32(4294967295)))) { goto B418; }
if (((F1320::run($l53)) & 1)) { goto B424; }
if (((((F1320::run((namespace\__loadI32($l23)))) & 1) === 0))) { goto B418; }
B424:
$t115 = namespace\__loadI64($l0 + 32);
if ((!(($l19 ^ \PHP_INT_MIN) < ($t115 ^ \PHP_INT_MIN)))) { goto B308; }
$t117 = namespace\__loadI32($l0 + 24);
$t118 = namespace\__loadI3216U((($l23 + 20) & 0xFFFFFFFF));
$l57 = (F1310::run(($t117 + $l25) & 0xFFFFFFFF, $t118, $l37));
goto B415;
B418:
$t120 = namespace\__loadI64($l0 + 32);
if ((!(($l19 ^ \PHP_INT_MIN) < ($t120 ^ \PHP_INT_MIN)))) { goto B309; }
$t122 = namespace\__loadI32($l0 + 24);
$t123 = namespace\__loadI3216U((($l23 + 20) & 0xFFFFFFFF));
$l57 = (F1310::run(($t122 + $l25) & 0xFFFFFFFF, $l37, $t123));
B415:
$l27 = ((($l38 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN))) ? $l28 : $l38;
$l39 = $l38;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l39 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B456; }
if ((((namespace\__loadI328U($l11)) === 1))) { goto B455; }
$l27 = $l39;
B456:
$t128 = namespace\__loadI64($l0 + 32);
if ((!(($l19 ^ \PHP_INT_MIN) < ($t128 ^ \PHP_INT_MIN)))) { goto B452; }
$l11 = (namespace\__loadI328S($l23 + 27));
$l35 = ((namespace\__loadI32($l0 + 24)) + $l25) & 0xFFFFFFFF;
$l32 = ($l23 + 20) & 0xFFFFFFFF;
$t132 = namespace\__loadI3216U($l32);
$l33 = (F277::run($l35, $t132)) & 65535;
$l58 = (float)$l33;
$l36 = (namespace\__loadI32($l23));
if ((($l36 === 0))) { goto B479; }
if ((($l36 === 57344))) { goto B479; }
namespace\__storeI328($l14 + 383, $l22);
$l59 = $l57;
if (((($l12 & 1) === 0))) { goto B476; }
$l59 = (float)($l48 >= 0x80000000 ? $l48 - 0x100000000 : $l48);
$l33 = 0;
if (((((((int)(($l57 == (0.0)))) | $l50) & 1) === 0))) { goto B478; }
$l60 = $l57;
goto B477;
B479:
$l54 = $l54 + $l57;
$l36 = (namespace\__loadI3216U($l32));
if ((($l36 === 65535))) { goto B498; }
$l35 = (F123::run($l35, $l36, 0, 65535));
namespace\__storeF32((namespace\f74(($l14 + 432) & 0xFFFFFFFF, 4, 4178815051)), namespace\__f32(($l20 * (namespace\__fdiv($l54, (1000.0))))));
namespace\__storeI32((namespace\f74(($l14 + 432) & 0xFFFFFFFF, 4, 4178815051)), 0);
namespace\__storeF32((namespace\f74(($l14 + 432) & 0xFFFFFFFF, 4, 4178815051)), namespace\__f32((float)($l35 & 65535)));
B498:
if (((($l11 >= 0x80000000 ? $l11 - 0x100000000 : $l11) > namespace\__s32(4294967295)))) { goto B516; }
$l11 = ($l46 + (namespace\__mul32((($l27 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$l39 = $l27;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l38 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B515; }
$l40 = (namespace\__loadI32($l11));
if ((($l40 === 0))) { goto B525; }
if ((($l40 === 57344))) { goto B525; }
namespace\__storeI32((namespace\f74(($l14 + 328) & 0xFFFFFFFF, 4, 4178815051)), $l40);
B525:
$l39 = (\is_int($v64 = $l39 + -1) ? $v64 : namespace\__add64($l39, -1));
$l11 = ($l11 + 4294967268) & 0xFFFFFFFF;
continue 1;
}
B516:
$l39 = $l38;
if (((($l12 & 1) === 0))) { goto B514; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l39 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B515; }
$l11 = (namespace\__loadI32($l40));
if ((($l11 === 0))) { goto B547; }
if ((($l11 === 57344))) { goto B547; }
namespace\__storeI32((namespace\f74(($l14 + 352) & 0xFFFFFFFF, 4, 4178815051)), $l11);
B547:
$l39 = (\is_int($v64 = $l39 + 1) ? $v64 : namespace\__add64($l39, 1));
$l40 = ($l40 + 28) & 0xFFFFFFFF;
continue 1;
}
B515:
F1321::run($l0, $l19, $l45, $l28, $l38, $l27, $l54, $l58, $l20, ($l14 + 432) & 0xFFFFFFFF);
if (((($l12 & 1) === 0))) { goto B513; }
$l29 = (namespace\__loadI328U((($l23 + 25) & 0xFFFFFFFF))) | $l29;
$l55 = $l55 + ($l4 + ($l57 + $l58));
$l38 = (namespace\__loadI64($l0 + 32));
goto B512;
B514:
F1321::run($l0, $l19, $l45, $l28, $l38, $l27, $l54, $l58, $l20, ($l14 + 432) & 0xFFFFFFFF);
B513:
$l38 = (namespace\__loadI64($l0 + 32));
if ((($l33 === 0))) { goto B512; }
if ((!(($l19 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B313; }
$t163 = namespace\__loadI32($l0 + 24);
$l59 = (F1251::run($l58));
$t165 = F123::run(($t163 + $l25) & 0xFFFFFFFF, 65535, 0, (($l59 != $l59)) ? 0 : (namespace\__sat_u32((namespace\__fmin((namespace\__fmax($l59, (0.0))), (65535.0))))));
F1160::run($l1, $t165);
namespace\__storeI32((namespace\f74(($l14 + 384) & 0xFFFFFFFF, 4, 4178815051)), 0);
B512:
if ((!(($l19 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B312; }
$t168 = namespace\__loadI32($l0 + 24);
$t169 = namespace\__loadI3216U($l32);
$t170 = F1307::run(($t168 + $l25) & 0xFFFFFFFF, $t169);
$l41 = ($l41 + ($l20 * (namespace\__fdiv($l57, (1000.0))))) + ($l8 + ($l24 * ((float)($t170 & 65535))));
$l54 = $l54 + ($l4 + $l58);
$l37 = (namespace\__loadI3216U($l32));
$l53 = (namespace\__loadI32($l23));
$l36 = (namespace\__loadI328U($l23 + 27));
$l38 = $l27;
$l35 = $l26;
continue 2;
B478:
$t174 = F1251::run(($l55 + $l59) + $l57);
$t175 = namespace\__loadI328U((($l23 + 23) & 0xFFFFFFFF));
$l33 = ((int)(((((namespace\__sat_s32($t174)) + 4294901762) & 0xFFFFFFFF) < 4294901763))) | $t175;
$l22 = $l33 & 1;
$l60 = ($l22) ? $l57 : (0.0);
$l55 = ($l22) ? $l55 : ($l55 + $l57);
$l33 = $l33 ^ 1;
B477:
$t176 = namespace\__loadI32($l14 + 352);
$l39 = (namespace\__loadI64($l14 + 360));
$l22 = (int)(($l39 === 0));
$l60 = (F1319::run($l35, $l1, ($l14 + 384) & 0xFFFFFFFF, $l52, $l51, $l50, $l49, $l48, $l55, ($l22) ? 1299072 : $t176, $l39, $l29, $l60, $l4, $l44, ($l14 + 383) & 0xFFFFFFFF));
$l55 = $l55 + $l59;
$l59 = $l60 - ($l55 - $l57);
$l55 = $l57 + ($l60 - $l55);
$l33 = $l33 & 1;
if (($l22)) { goto B623; }
namespace\__storeI64($l14 + 360, 0);
B623:
$l59 = ($l33) ? $l59 : $l55;
$l36 = (namespace\__loadI32($l23));
B476:
$l52 = (namespace\__loadI3216U($l32));
if ((($l52 === 0))) { goto B633; }
$l51 = $l36;
goto B632;
B633:
F1318::run($l0, $l36);
$l52 = (namespace\__loadI3216U($l32));
$l51 = (namespace\__loadI32($l23));
B632:
$l54 = $l54 + $l59;
$l33 = ($l23 + 23) & 0xFFFFFFFF;
$l50 = (namespace\__loadI328U($l33));
$l39 = $l38;
if (((($l11 >= 0x80000000 ? $l11 - 0x100000000 : $l11) >= namespace\__s32(0)))) { goto B654; }
$l11 = (namespace\__loadI32($l14 + 328));
$l17 = (namespace\__loadI64($l14 + 336));
$l39 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l39 === 0))) { goto B662; }
$l40 = (namespace\__loadI32($l11));
namespace\__storeI32((namespace\f74(($l14 + 352) & 0xFFFFFFFF, 4, 4178815051)), $l40);
$l39 = (\is_int($v64 = $l39 + -1) ? $v64 : namespace\__add64($l39, -1));
$l11 = ($l11 + 4) & 0xFFFFFFFF;
continue 1;
}
B662:
if ((($l17 === 0))) { goto B676; }
namespace\__storeI64($l14 + 336, 0);
B676:
$l11 = ($l46 + (namespace\__mul32((($l27 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$l39 = $l27;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l38 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B653; }
$l40 = (namespace\__loadI32($l11));
if ((($l40 === 0))) { goto B687; }
if ((($l40 === 57344))) { goto B687; }
namespace\__storeI32((namespace\f74(($l14 + 352) & 0xFFFFFFFF, 4, 4178815051)), $l40);
B687:
$l39 = (\is_int($v64 = $l39 + -1) ? $v64 : namespace\__add64($l39, -1));
$l11 = ($l11 + 4294967268) & 0xFFFFFFFF;
continue 1;
}
B654:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l39 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B704; }
$l49 = 0;
goto B652;
B704:
$l11 = (namespace\__loadI32($l40));
if ((($l11 === 0))) { goto B710; }
if ((($l11 === 57344))) { goto B710; }
namespace\__storeI32((namespace\f74(($l14 + 352) & 0xFFFFFFFF, 4, 4178815051)), $l11);
B710:
$l39 = (\is_int($v64 = $l39 + 1) ? $v64 : namespace\__add64($l39, 1));
$l40 = ($l40 + 28) & 0xFFFFFFFF;
continue 1;
}
B653:
$l49 = ((int)(($l27 !== $l28))) | ($l50 ^ 1);
B652:
F1321::run($l0, $l19, $l45, $l28, $l38, $l27, $l54, $l58, $l20, ($l14 + 432) & 0xFFFFFFFF);
$t203 = namespace\__loadI64($l0 + 32);
if ((!(($l19 ^ \PHP_INT_MIN) < ($t203 ^ \PHP_INT_MIN)))) { goto B311; }
$t205 = namespace\__loadI328U($l33);
$l54 = $l54 + (($l4 + $l58) + (($t205) ? $l44 : (0.0)));
$t206 = namespace\__loadI32($l0 + 24);
$t207 = namespace\__loadI3216U($l32);
$t208 = F1307::run(($t206 + $l25) & 0xFFFFFFFF, $t207);
$t209 = namespace\__loadI328U($l33);
$l41 = ($l41 + ($l20 * (namespace\__fdiv($l57, (1000.0))))) + (($l8 + ($l24 * ((float)($t208 & 65535)))) + (($t209) ? $l9 : (0.0)));
$l37 = (namespace\__loadI3216U($l32));
$l48 = namespace\__sat_s32($l58);
$l53 = (namespace\__loadI32($l23));
$l36 = (namespace\__loadI328U($l23 + 27));
$l12 = 1;
$l22 = (namespace\__loadI328U($l14 + 383));
$l38 = $l27;
continue 3;
B455:
$l11 = ($l11 + 28) & 0xFFFFFFFF;
$l39 = (\is_int($v64 = $l39 + 1) ? $v64 : namespace\__add64($l39, 1));
continue 1;
}
B452:
break;
}
break;
}
namespace\f48(2089407525, 581);
namespace\__trap();
B313:
namespace\f48(2089407525, 767);
namespace\__trap();
B312:
namespace\f48(2089407525, 798);
namespace\__trap();
B311:
namespace\f48(2089407525, 1123);
namespace\__trap();
B310:
namespace\f48(2089407525, 1171);
namespace\__trap();
B309:
namespace\f48(2089407525, 534);
namespace\__trap();
B308:
namespace\f48(2089407525, 523);
namespace\__trap();
B307:
namespace\f48(2089407525, 441);
namespace\__trap();
B306:
namespace\f48(2089407525, 407);
namespace\__trap();
B109:
namespace\f45(2089407525, 272);
namespace\__trap();
B108:
namespace\f48(2089407525, 259);
namespace\__trap();
B107:
namespace\f48(2089407525, 239);
namespace\__trap();
B106:
namespace\f48(2089407525, 238);
namespace\__trap();
B105:
namespace\f48(2089407525, 210);
namespace\__trap();
B104:
namespace\f45(2089407525, 200);
namespace\__trap();
B103:
namespace\f48(2089407525, 153);
namespace\__trap();
B102:
$l58 = 0.0;
$l40 = (int)(($l8 != (0.0)));
$l11 = (int)((($l11 & 255) === 1));
$l4 = ($l20 * (85.33333333333333)) + (1.0E-9);
$l30 = 0;
$l32 = (int)(($l20 > (0.0)));
if ((($l32 === 0))) { goto B813; }
$l30 = namespace\__sat_s64((\floor((((namespace\__fdiv($l20, (0.75))) * (65536.0)) + (0.5)))));
B813:
$l11 = $l40 | $l11;
$l40 = ($l23 + 768) & 0xFFFFFFFF;
$l4 = \floor($l4);
if (((((int)(($l8 > (0.0)))) === 0))) { goto B822; }
$l58 = ((\floor(((namespace\__fdiv($l8, (0.75))) * (65536.0)))) * (1.1444091796875E-5)) - $l8;
B822:
$l36 = (namespace\__loadI3216U($l40));
$l35 = $l32 & $l11;
$l59 = $l4 * (0.01171875);
$l32 = (namespace\__loadI32($l3));
if ((($l20 <= (0.0)))) { goto B836; }
$t219 = namespace\__loadF64($l23 + 1096);
$t220 = namespace\__loadI328U($l23 + 1104);
if (((((((int)(($t219 != $l20))) | ($l35 ^ $t220)) & 1) === 0))) { goto B836; }
$l42 = ($l23 + 1048) & 0xFFFFFFFF;
namespace\f78(($l14 + 152) & 0xFFFFFFFF, 0, 0, 0, 8, 95, 0, 2746584727);
namespace\__storeI64($l14 + 536, 0);
namespace\__storeI32($l14 + 532, 0);
namespace\__storeI64($l14 + 544, (namespace\__loadI64($l14 + 168)));
namespace\__storeI6432($l14 + 528, (namespace\__loadI64($l14 + 152)));
namespace\f78(($l14 + 128) & 0xFFFFFFFF, 0, 0, 0, 4, 95, 0, 2746584727);
namespace\__storeI64($l14 + 512, 0);
namespace\__storeI32($l14 + 508, 0);
namespace\__storeI64($l14 + 520, (namespace\__loadI64($l14 + 144)));
namespace\__storeI6432($l14 + 504, (namespace\__loadI64($l14 + 128)));
$l38 = 32;
$l11 = 64;
$l25 = ($l23 + 768) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l38 === 127))) { goto B861; }
$t227 = namespace\__loadI64($l23 + 408);
if ((!(($l38 ^ \PHP_INT_MIN) < ($t227 ^ \PHP_INT_MIN)))) { goto B833; }
$l40 = (namespace\__loadI3216U((((namespace\__loadI32($l23 + 400)) + $l11) & 0xFFFFFFFF)));
$l39 = (namespace\__loadI64($l23 + 384));
if ((($l35 === 0))) { goto B875; }
if ((!(($l38 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B834; }
$t235 = namespace\__loadI3216U((((namespace\__loadI32($l23 + 376)) + $l11) & 0xFFFFFFFF));
$l4 = (F1306::run($l23, $t235, $l59));
goto B874;
B875:
if ((!(($l38 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B835; }
$t239 = namespace\__loadI3216U((((namespace\__loadI32($l23 + 376)) + $l11) & 0xFFFFFFFF));
$l33 = (F1307::run($l23, $t239));
$t241 = namespace\__loadI3216U($l25);
$l4 = (namespace\__fdiv($l20, ((float)$t241))) * ((float)($l33 & 65535));
B874:
namespace\__storeF64((namespace\f74(($l14 + 528) & 0xFFFFFFFF, 8, 2746584727)), $l4);
namespace\__storeF32((namespace\f74(($l14 + 504) & 0xFFFFFFFF, 4, 2746584727)), namespace\__f32(((namespace\__fdiv(($l4 * (1000.0)), $l20)) - ((float)$l40))));
$l38 = (\is_int($v64 = $l38 + 1) ? $v64 : namespace\__add64($l38, 1));
$l11 = ($l11 + 2) & 0xFFFFFFFF;
continue 1;
}
B861:
namespace\__storeI64($l14 + 472, (namespace\__loadI64($l14 + 544)));
namespace\__storeI64($l14 + 464, (namespace\__loadI64($l14 + 536)));
namespace\__storeI64($l14 + 456, (namespace\__loadI64($l14 + 528)));
namespace\__storeI64($l14 + 480, (namespace\__loadI64($l14 + 504)));
namespace\__storeI64($l14 + 488, (namespace\__loadI64($l14 + 512)));
namespace\__storeI64($l14 + 496, (namespace\__loadI64($l14 + 520)));
F1322::run($l42);
namespace\__copy($__bloodpdfEngineM, $l42, ($l14 + 456) & 0xFFFFFFFF, 48);
namespace\__storeI328($l23 + 1104, $l35);
namespace\__storeF64($l23 + 1096, $l20);
B836:
$l11 = (int)(($l20 > (0.0)));
$l40 = (int)(($l27 < -6917529027641081856));
if (((((int)(($l20 > (0.0)))) === 0))) { goto B923; }
if (((($l26 & 1) === 0))) { goto B923; }
$l11 = (int)(((namespace\__loadI64((($l23 + 1432) & 0xFFFFFFFF))) !== 0));
B923:
$l60 = (float)$l36;
$l31 = $l36;
$l32 = ($l40) ? $l3 : $l32;
$l42 = (($l18 * 1624) & 0xFFFFFFFF);
$l33 = $l11 ^ 1;
$l48 = $l35 ^ 4294967295;
$l54 = 0.0;
$l43 = 0;
$l34 = 0;
$l25 = 0;
$l40 = 0;
$l39 = 0;
$l41 = 0.0;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l18 = ($l22 + $l42) & 0xFFFFFFFF;
$l37 = $l25;
$l53 = $l40;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l38 = $l39;
if ((!(($l38 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B973; }
$l22 = ($l32 + (($l38 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l23 = (namespace\__loadI328U($l22));
$l27 = $l23;
$l25 = ($l23 + 4294967264) & 0xFFFFFFFF;
$l40 = $l25 & 255;
if (($l33 | ((int)(($l40 > 94))))) { goto B972; }
if ((((int)(($l9 != (0.0)))) & ((int)(($l23 === 32))))) { goto B971; }
$l50 = $l37 & 255;
if (($l34 & ((int)(($l50 === 0))))) { goto B971; }
if (((($l29 & 1) === 0))) { goto B991; }
if ((!(($l19 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B990; }
if (((F86::run($l18, $l23, $l12)) & 1)) { goto B971; }
B991:
if ((!(($l19 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B1000; }
$t263 = namespace\__loadI64($l18 + 1384);
if ((!(($l27 ^ \PHP_INT_MIN) < ($t263 ^ \PHP_INT_MIN)))) { goto B1003; }
$l61 = $l25 & 255;
$t265 = namespace\__loadI32($l18 + 1376);
$l52 = ($l23 << (1 & 31)) & 0xFFFFFFFF;
$l45 = (namespace\__loadI3216U((($t265 + $l52) & 0xFFFFFFFF)));
$l25 = 0;
if ((((($l34 & $l26) & 1) === 0))) { goto B1015; }
$l25 = ($l50 + 4294967264) & 0xFFFFFFFF;
if (((($l25 & 255) !== $l25))) { goto B1013; }
$l39 = namespace\__add64((namespace\__mul64(($l25 & 255), 95)), $l61);
$t269 = namespace\__loadI64($l18 + 1432);
if ((!(($l39 ^ \PHP_INT_MIN) < ($t269 ^ \PHP_INT_MIN)))) { goto B1014; }
$l25 = (namespace\__loadI3216U((((namespace\__loadI32($l18 + 1424)) + (((($l39 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1015:
if (((($l45 & 65535) === 0))) { goto B971; }
$l50 = $l25 & 65535;
if ((($l50 === 32768))) { goto B971; }
if ((($l21 === 0))) { goto B1034; }
if (((F1311::run($l18, $l23)) & 1)) { goto B971; }
B1034:
if (((($l48 & ((int)(($l50 === 0)))) | $l11) & 1)) { goto B958; }
$l39 = $l43;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l39 === 0))) === 0))) { goto B1046; }
$l11 = 1;
goto B958;
B1046:
F1161::run($l1, 0.0);
$l39 = (\is_int($v64 = $l39 + -1) ? $v64 : namespace\__add64($l39, -1));
continue 1;
}
B1014:
namespace\f48(2089407525, 1428);
namespace\__trap();
B1013:
namespace\f45(2089407525, 1434);
namespace\__trap();
B1003:
namespace\f48(2089407525, 1418);
namespace\__trap();
B1000:
namespace\f48(2089407525, 1408);
namespace\__trap();
B990:
namespace\f48(2089407525, 1404);
namespace\__trap();
B973:
$l40 = 0;
$l9 = 0.0;
if (((($l43 ^ \PHP_INT_MIN) < (16 ^ \PHP_INT_MIN)))) { goto B1074; }
$l4 = \abs($l54);
if ((($l4 >= (0.0002)))) { goto B1077; }
if (((($l43 ^ \PHP_INT_MIN) < (32 ^ \PHP_INT_MIN)))) { goto B1074; }
if (((((int)(($l4 >= (0.00015)))) === 0))) { goto B1074; }
B1077:
$l8 = $l8 + (namespace\__fdiv($l54, (namespace\__u64tof($l43))));
B1074:
$l32 = 0;
goto B62;
B972:
if ((($l40 < 95))) { goto B971; }
F120::run(($l14 + 312) & 0xFFFFFFFF, $l3, $l38);
$l39 = (namespace\__loadI64($l14 + 320));
$l23 = (namespace\__loadI32($l14 + 312));
if (((F82::run($l23)) & 1)) { continue 1; }
if (((($l19 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B970; }
namespace\f48(2089407525, 1655);
namespace\__trap();
B971:
namespace\__storeI32($l14 + 312, $l23);
$l39 = (\is_int($v64 = $l38 + 1) ? $v64 : namespace\__add64($l38, 1));
namespace\__storeI64($l14 + 320, $l39);
if ((!(($l19 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B969; }
$t291 = namespace\__loadI64((($l18 + 384) & 0xFFFFFFFF));
if ((!(($l27 ^ \PHP_INT_MIN) < ($t291 ^ \PHP_INT_MIN)))) { goto B968; }
$l40 = (namespace\__loadI3216U((((namespace\__loadI32((($l18 + 376) & 0xFFFFFFFF))) + (($l23 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if (($l21 & ((int)((($l39 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))))) { goto B1117; }
$l25 = $l23;
goto B966;
B1117:
$l25 = $l23;
if (((((F1311::run($l18, $l23)) & 1) === 0))) { goto B966; }
goto B967;
B970:
$l25 = 0;
$l40 = (F79::run($l18, $l23));
if (($l21 & ((int)((($l39 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))))) { goto B967; }
goto B966;
B969:
namespace\f48(2089407525, 1641);
namespace\__trap();
B968:
namespace\f48(2089407525, 1641);
namespace\__trap();
B967:
F120::run(($l14 + 296) & 0xFFFFFFFF, $l3, $l39);
if ((!(($l19 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B965; }
$l27 = (namespace\__loadI64($l14 + 304));
$l50 = (namespace\__loadI32($l14 + 296));
$t303 = F79::run($l18, $l50);
$l45 = (($l40 << (16 & 31)) & 0xFFFFFFFF) | ($t303 & 65535);
if ((!(($l27 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B1151; }
$l52 = ($l18 + 288) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l52)) === 0))) { goto B1151; }
F120::run(($l14 + 280) & 0xFFFFFFFF, $l3, $l27);
$l61 = (namespace\__loadI64($l14 + 288));
$l51 = (namespace\__loadI32($l14 + 280));
$l49 = (F79::run($l18, $l51));
$t310 = namespace\__loadI32((($l18 + 280) & 0xFFFFFFFF));
$l62 = (namespace\__loadI64($l52));
$l62 = (F933::run((($l62 === 0)) ? 1299072 : $t310, $l62, $l45, $l49));
if (((($l62 & 255) !== 1))) { goto B1151; }
$l40 = (((($l62 >> 16) & 281474976710655)) & 0xFFFFFFFF);
$l25 = ((int)(($l23 === 102))) & ((int)(($l50 === 102)));
if ((($l25 !== 1))) { goto B1173; }
if ((($l51 !== 105))) { goto B1173; }
$l45 = 0;
$l50 = 64259;
goto B960;
B1173:
if (((($l25 & ((int)(($l51 === 108)))) === 0))) { goto B1183; }
$l45 = 0;
$l50 = 64260;
goto B960;
B1183:
if (((($l61 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B964; }
if (((($l28 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN)))) { goto B964; }
$t319 = namespace\__loadI328S($l22);
if (((($t319 >= 0x80000000 ? $t319 - 0x100000000 : $t319) <= namespace\__s32(4294967231)))) { goto B963; }
if ((($l61 === $l28))) { goto B1197; }
$t322 = namespace\__loadI328S((($l32 + (($l61 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t322 >= 0x80000000 ? $t322 - 0x100000000 : $t322) <= namespace\__s32(4294967231)))) { goto B962; }
B1197:
F701::run(($l14 + 88) & 0xFFFFFFFF, $l22, (\is_int($v64 = $l61 - $l38) ? $v64 : namespace\__sub64($l61, $l38)), 4178815051);
$t324 = namespace\__loadI32($l14 + 88);
$t325 = namespace\__loadI32($l14 + 92);
$t326 = namespace\__loadI64($l14 + 96);
$t327 = namespace\__loadI64($l14 + 104);
$l50 = (F122::run($l18, $t324, $t325, $t326, $t327)) | 1073741824;
$l45 = 0;
$l39 = $l61;
$l25 = 0;
goto B959;
B1151:
$t329 = namespace\__loadI32((($l18 + 256) & 0xFFFFFFFF));
$l38 = (namespace\__loadI64((($l18 + 264) & 0xFFFFFFFF)));
F1309::run(($l14 + 72) & 0xFFFFFFFF, (($l38 === 0)) ? 1299072 : $t329, $l38, $l45);
if (((((namespace\__loadI64($l14 + 72)) & 255) !== 1))) { goto B966; }
$l40 = ((namespace\__loadI64($l14 + 80)) & 0xFFFFFFFF);
$l45 = 0;
$l50 = (F1323::run($l23, $l50));
$l39 = $l27;
$l25 = 0;
goto B959;
B966:
$l45 = 1;
if (((($l29 & 1) === 0))) { goto B1233; }
if ((!(($l19 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B961; }
$t337 = F1016::run($l18, $l23, $l40, $l12);
$t338 = $l40 & 65535;
$l40 = $t337;
$l25 = (($t338 === ($l40 & 65535))) ? $l25 : 0;
B1233:
$l50 = $l23;
goto B959;
B965:
namespace\f48(2089407525, 1698);
namespace\__trap();
B964:
namespace\f48(2089407525, 1781);
namespace\__trap();
B963:
namespace\f52(2089407525, 1781);
namespace\__trap();
B962:
namespace\f52(2089407525, 1781);
namespace\__trap();
B961:
namespace\f48(2089407525, 1857);
namespace\__trap();
B960:
$l39 = $l61;
$l23 = 102;
$l25 = 0;
B959:
$l18 = $l40 & 65535;
if (($l18)) { goto B1265; }
F1318::run($l0, $l23);
B1265:
if ((((($l34 & $l26) & 1) === 0))) { goto B1288; }
$t341 = namespace\__loadI64($l0 + 32);
if ((!(($l19 ^ \PHP_INT_MIN) < ($t341 ^ \PHP_INT_MIN)))) { goto B1287; }
$l22 = ((namespace\__loadI32($l0 + 24)) + $l42) & 0xFFFFFFFF;
$l34 = $l37 & 255;
if ((($l34 === 0))) { goto B1297; }
if ((($l25 === 0))) { goto B1297; }
$l52 = ($l22 + 1432) & 0xFFFFFFFF;
$l38 = (namespace\__loadI64($l52));
if ((($l38 === 0))) { goto B1297; }
$l34 = ($l34 + 4294967264) & 0xFFFFFFFF;
if (((($l34 & 255) !== $l34))) { goto B1286; }
$l37 = ($l25 + 4294967264) & 0xFFFFFFFF;
if (((($l37 & 255) !== $l37))) { goto B1285; }
$l27 = namespace\__add64((namespace\__mul64(($l34 & 255), 95)), ($l37 & 255));
if ((!(($l27 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B1284; }
$t351 = namespace\__loadI32($l22 + 1424);
$l37 = ((($l27 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF;
$l34 = (namespace\__loadI3216U((($t351 + $l37) & 0xFFFFFFFF)));
if ((($l34 !== 32768))) { goto B1317; }
$l34 = (F965::run($l22, $l53, $l40));
$l34 = (($l34 === 4294934528)) ? 0 : $l34;
$l53 = (namespace\__loadI32($l22 + 1424));
if ((((namespace\__loadI64($l22 + 1440)) !== 0))) { goto B1329; }
$l38 = (namespace\__loadI64($l52));
namespace\__store24($l14 + 456, 0, $l38, $l53);
F1324::run(($l14 + 456) & 0xFFFFFFFF, $l38, $l38);
$l53 = (namespace\__loadI32($l14 + 456));
$l38 = (namespace\__loadI64($l14 + 464));
namespace\__storeI64($l22 + 1440, (namespace\__loadI64($l14 + 472)));
namespace\__storeI64($l52, $l38);
namespace\__storeI32($l22 + 1428, 0);
namespace\__storeI32($l22 + 1424, $l53);
B1329:
namespace\__storeI3216((($l53 + $l37) & 0xFFFFFFFF), $l34);
B1317:
if (((($l34 & 65535) === 0))) { goto B1288; }
$t363 = namespace\__loadI3216U($l22 + 768);
$l4 = namespace\__fdiv((((float)namespace\__s32((namespace\__s16_32($l34 & 65535)))) * (1000.0)), ((float)$t363));
goto B1296;
B1297:
$l49 = ($l22 + 1456) & 0xFFFFFFFF;
$l38 = (namespace\__loadI64($l49));
if ((($l38 !== 0))) { goto B1358; }
$l4 = (F1310::run($l22, $l53, $l40));
goto B1296;
B1358:
$l27 = (namespace\__add64(((\is_int($v64 = $l53 * 97) ? $v64 : namespace\__mul64($l53, 97))), $l40)) & 255;
if ((!(($l27 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B1283; }
$l37 = ((($l27 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l52 = (($l53 << (16 & 31)) & 0xFFFFFFFF) | $l18;
if ((($l52 === 0))) { goto B1374; }
$l34 = ((namespace\__loadI32($l22 + 1448)) + $l37) & 0xFFFFFFFF;
if ((((namespace\__loadI32($l34)) === $l52))) { goto B1373; }
B1374:
$l34 = (F965::run($l22, $l53, $l40));
$l53 = (namespace\__loadI32($l22 + 1448));
if ((((namespace\__loadI64($l22 + 1464)) !== 0))) { goto B1388; }
$l38 = (namespace\__loadI64($l49));
namespace\__store24($l14 + 456, 0, $l38, $l53);
F1325::run(($l14 + 456) & 0xFFFFFFFF, $l38, $l38);
$l53 = (namespace\__loadI32($l14 + 456));
$l38 = (namespace\__loadI64($l14 + 464));
namespace\__storeI64($l22 + 1464, (namespace\__loadI64($l14 + 472)));
namespace\__storeI64($l49, $l38);
namespace\__storeI32($l22 + 1452, 0);
namespace\__storeI32($l22 + 1448, $l53);
B1388:
$l37 = ($l53 + $l37) & 0xFFFFFFFF;
namespace\__storeI32($l37 + 4, $l34);
namespace\__storeI32($l37, $l52);
goto B1372;
B1373:
$l34 = (namespace\__loadI32($l34 + 4));
B1372:
if ((($l34 === 0))) { goto B1288; }
$t382 = namespace\__loadI3216U($l22 + 768);
$l4 = namespace\__fdiv((((float)($l34 >= 0x80000000 ? $l34 - 0x100000000 : $l34)) * (1000.0)), ((float)$t382));
B1296:
if ((($l4 == (0.0)))) { goto B1288; }
if (($l11 & 1)) { goto B1424; }
$l38 = $l43;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l38 === 0))) { goto B1424; }
F1161::run($l1, 0.0);
$l38 = (\is_int($v64 = $l38 + -1) ? $v64 : namespace\__add64($l38, -1));
continue 1;
}
B1424:
$l27 = (namespace\__loadI64($l1 + 232));
$l38 = (\is_int($v64 = $l27 + -1) ? $v64 : namespace\__add64($l27, -1));
if (((($l27 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN)))) { goto B1282; }
$t388 = F1326::run($l1, $l38);
F1327::run($l1, $l38, namespace\__f32($t388 + (namespace\__f32($l4))));
$l41 = $l41 + ($l20 * (namespace\__fdiv($l4, (1000.0))));
$l11 = 1;
B1288:
if ((($l25 === 0))) { goto B1449; }
if (($l18)) { goto B1448; }
B1449:
$l17 = (namespace\__loadI64($l0 + 32));
if ((!(($l19 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B1281; }
$l22 = (namespace\__loadI32($l0 + 24));
$l18 = (F121::run(($l22 + $l42) & 0xFFFFFFFF, $l40, $l50));
goto B1447;
B1448:
$l17 = (namespace\__loadI64($l0 + 32));
if ((!(($l19 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B1280; }
$l22 = (namespace\__loadI32($l0 + 24));
$l34 = ($l22 + $l42) & 0xFFFFFFFF;
$l37 = ($l34 + 1384) & 0xFFFFFFFF;
$t398 = namespace\__loadI64($l37);
$l38 = $l25;
if ((!(($l38 ^ \PHP_INT_MIN) < ($t398 ^ \PHP_INT_MIN)))) { goto B1279; }
$l53 = ($l34 + 1376) & 0xFFFFFFFF;
$t400 = namespace\__loadI32($l53);
$l52 = ($l25 << (1 & 31)) & 0xFFFFFFFF;
$l18 = (namespace\__loadI3216U((($t400 + $l52) & 0xFFFFFFFF)));
if (($l18)) { goto B1447; }
$l18 = (F121::run($l34, $l40, $l50));
if (($l18 & 65535)) { goto B1484; }
$l18 = 0;
goto B1447;
B1484:
$l27 = (namespace\__loadI64($l37));
if ((!(($l38 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B1278; }
$l50 = (namespace\__loadI32($l53));
$l49 = ($l34 + 1392) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l49)) !== 0))) { goto B1498; }
namespace\__store24($l14 + 456, 0, $l27, $l50);
F1328::run(($l14 + 456) & 0xFFFFFFFF, $l27, $l27, 4178815051);
$l50 = (namespace\__loadI32($l14 + 456));
$l38 = (namespace\__loadI64($l14 + 464));
namespace\__storeI64($l49, (namespace\__loadI64($l14 + 472)));
namespace\__storeI64($l37, $l38);
namespace\__storeI32((($l34 + 1380) & 0xFFFFFFFF), 0);
namespace\__storeI32($l53, $l50);
B1498:
namespace\__storeI3216((($l50 + $l52) & 0xFFFFFFFF), $l18);
B1447:
F1160::run($l1, $l18);
$l43 = (\is_int($v64 = $l43 + 1) ? $v64 : namespace\__add64($l43, 1));
if ((($l43 === 0))) { goto B1277; }
$l18 = $l11 & 1;
if ((($l18 === 0))) { goto B1524; }
F1161::run($l1, 0.0);
B1524:
if ((($l25 === 0))) { goto B1531; }
if ((!(($l19 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B1276; }
$l34 = ($l22 + $l42) & 0xFFFFFFFF;
$t417 = namespace\__loadI64((($l34 + 408) & 0xFFFFFFFF));
if ((!(($l25 ^ \PHP_INT_MIN) < ($t417 ^ \PHP_INT_MIN)))) { goto B1275; }
$l34 = (namespace\__loadI3216U((((namespace\__loadI32((($l34 + 400) & 0xFFFFFFFF))) + (($l25 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
goto B1530;
B1531:
if ((!(($l19 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B1274; }
$l34 = (F277::run(($l22 + $l42) & 0xFFFFFFFF, $l40));
B1530:
$l4 = ($l45) ? ((($l23 === 32)) ? $l9 : (0.0)) : (0.0);
if ((($l35 === 0))) { goto B1556; }
$l55 = (float)($l34 & 65535);
$l57 = (F1306::run(($l22 + $l42) & 0xFFFFFFFF, $l40, $l59));
$l44 = $l57;
goto B1555;
B1556:
$t425 = F1307::run(($l22 + $l42) & 0xFFFFFFFF, $l40);
$l57 = $l24 * ((float)($t425 & 65535));
if (((((int)(($l20 > (0.0)))) === 0))) { goto B1554; }
if ((($l4 == (0.0)))) { goto B1554; }
$l55 = (float)($l34 & 65535);
$l44 = $l20 * (namespace\__fdiv($l55, (1000.0)));
B1555:
if (($l18)) { goto B1574; }
$l38 = $l43;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l38 === 0))) { goto B1574; }
F1161::run($l1, 0.0);
$l38 = (\is_int($v64 = $l38 + -1) ? $v64 : namespace\__add64($l38, -1));
continue 1;
}
B1574:
$l38 = (namespace\__loadI64($l1 + 232));
$l27 = (\is_int($v64 = $l38 + -1) ? $v64 : namespace\__add64($l38, -1));
if (((($l38 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B1273; }
F1327::run($l1, $l27, namespace\__f32(((namespace\__fdiv((($l4 + $l44) * (1000.0)), $l20)) - $l55)));
if (($l36)) { goto B1553; }
$l11 = 1;
goto B1551;
B1554:
if (($l36)) { goto B1552; }
goto B1551;
B1553:
$l11 = 1;
if ((!(($l19 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B1272; }
B1552:
$l23 = (F1307::run(($l22 + $l42) & 0xFFFFFFFF, $l40));
namespace\f20(($l14 + 48) & 0xFFFFFFFF, $l23 & 65535, 0, $l30, $l30 >> (63 & 63));
$t436 = namespace\__loadI64($l14 + 56);
$l38 = (namespace\__loadI64($l14 + 48));
if ((($t436 !== ($l38 >> (63 & 63))))) { goto B1271; }
$l54 = $l54 + ($l58 + ((((float)(namespace\__divs64($l38, $l31))) * (1.1444091796875E-5)) - (namespace\__fdiv(($l20 * ((float)($l23 & 65535))), $l60))));
B1551:
$l41 = $l41 + ($l4 + ($l8 + $l57));
$l34 = 1;
continue 2;
B1287:
namespace\f48(2089407525, 1887);
namespace\__trap();
B1286:
namespace\f45(1914018926, 18);
namespace\__trap();
B1285:
namespace\f45(1914018926, 23);
namespace\__trap();
B1284:
namespace\f48(1914018926, 27);
namespace\__trap();
B1283:
namespace\f48(1914018926, 99);
namespace\__trap();
B1282:
namespace\f45(2089407525, 1914);
namespace\__trap();
B1281:
namespace\f48(2089407525, 1992);
namespace\__trap();
B1280:
namespace\f48(2089407525, 1950);
namespace\__trap();
B1279:
namespace\f48(2089407525, 1950);
namespace\__trap();
B1278:
namespace\f48(2089407525, 1976);
namespace\__trap();
B1277:
namespace\f45(2089407525, 2001);
namespace\__trap();
B1276:
namespace\f48(2089407525, 2015);
namespace\__trap();
B1275:
namespace\f48(2089407525, 2015);
namespace\__trap();
B1274:
namespace\f48(2089407525, 2029);
namespace\__trap();
B1273:
namespace\f45(2089407525, 2111);
namespace\__trap();
B1272:
namespace\f48(2089407525, 2129);
namespace\__trap();
B1271:
namespace\f45(2089407525, 2135);
namespace\__trap();
B958:
if ((($l50 === 0))) { goto B1672; }
$l62 = (namespace\__loadI64($l1 + 232));
$l39 = (\is_int($v64 = $l62 + -1) ? $v64 : namespace\__add64($l62, -1));
if (((($l62 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B1671; }
$l22 = (namespace\__loadI3216U($l18 + 768));
$t443 = F1326::run($l1, $l39);
$l4 = namespace\__fdiv((((float)namespace\__s32((namespace\__s16_32($l25 & 65535)))) * (1000.0)), ((float)$l22));
F1327::run($l1, $l39, namespace\__f32($t443 + (namespace\__f32($l4))));
$l41 = $l41 + ($l20 * (namespace\__fdiv($l4, (1000.0))));
B1672:
F1160::run($l1, $l45);
if ((($l43 === -1))) { goto B950; }
if (((($l11 & 1) === 0))) { goto B1690; }
$l47 = 0.0;
if ((($l35 === 0))) { goto B1694; }
$t447 = namespace\__loadI64($l18 + 1080);
if ((!(($l61 ^ \PHP_INT_MIN) < ($t447 ^ \PHP_INT_MIN)))) { goto B949; }
$l47 = (namespace\__loadF32((((namespace\__loadI32($l18 + 1072)) + (($l40 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1694:
F1161::run($l1, $l47);
B1690:
if ((($l36 === 0))) { goto B1706; }
$t452 = namespace\__loadI64($l18 + 384);
if ((!(($l27 ^ \PHP_INT_MIN) < ($t452 ^ \PHP_INT_MIN)))) { goto B948; }
$t455 = namespace\__loadI3216U((((namespace\__loadI32($l18 + 376)) + $l52) & 0xFFFFFFFF));
$l25 = (F1307::run($l18, $t455));
namespace\f20(($l14 + 112) & 0xFFFFFFFF, $l25 & 65535, 0, $l30, $l30 >> (63 & 63));
$t457 = namespace\__loadI64($l14 + 120);
$l39 = (namespace\__loadI64($l14 + 112));
if ((($t457 !== ($l39 >> (63 & 63))))) { goto B947; }
$l54 = $l54 + ($l58 + ((((float)(namespace\__divs64($l39, $l31))) * (1.1444091796875E-5)) - (namespace\__fdiv(($l20 * ((float)($l25 & 65535))), $l60))));
B1706:
$t460 = namespace\__loadI64($l18 + 1056);
if ((!(($l61 ^ \PHP_INT_MIN) < ($t460 ^ \PHP_INT_MIN)))) { goto B946; }
$t462 = namespace\__loadI64($l18 + 384);
if ((!(($l27 ^ \PHP_INT_MIN) < ($t462 ^ \PHP_INT_MIN)))) { goto B945; }
$l43 = (\is_int($v64 = $l43 + 1) ? $v64 : namespace\__add64($l43, 1));
$l39 = (\is_int($v64 = $l38 + 1) ? $v64 : namespace\__add64($l38, 1));
$t465 = namespace\__loadF64((((namespace\__loadI32($l18 + 1048)) + (($l40 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l41 = $l41 + ($l8 + $t465);
$l34 = 1;
$l53 = (namespace\__loadI3216U((((namespace\__loadI32($l18 + 376)) + (($l23 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l37 = $l23;
continue 1;
B1671:
break;
}
break;
}
namespace\f45(2089407525, 1492);
namespace\__trap();
B950:
namespace\f45(2089407525, 1521);
namespace\__trap();
B949:
namespace\f48(2089407525, 1530);
namespace\__trap();
B948:
namespace\f48(2089407525, 1546);
namespace\__trap();
B947:
namespace\f45(2089407525, 1556);
namespace\__trap();
B946:
namespace\f48(2089407525, 1585);
namespace\__trap();
B945:
namespace\f48(2089407525, 1593);
namespace\__trap();
B835:
namespace\f48(1373292363, 57);
namespace\__trap();
B834:
namespace\f48(1373292363, 46);
namespace\__trap();
B833:
namespace\f48(1373292363, 35);
namespace\__trap();
B101:
if ((((namespace\__loadI64($l14 + 368)) === 0))) { goto B99; }
$l23 = (namespace\__loadI32($l14 + 352));
B100:
namespace\f85($l23);
B99:
$l40 = ((namespace\__loadI32($l0 + 24)) + ((($l18 * 1624) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l39 = (namespace\__loadI64($l0 + 32));
$l11 = (namespace\__loadI328U($l14 + 383));
$l38 = (namespace\__loadI64($l14 + 336));
$l0 = (namespace\__loadI32($l14 + 328));
$l23 = $l0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l38 === 0))) { goto B1798; }
if (((($l19 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B1797; }
namespace\f48(2089407525, 1198);
namespace\__trap();
B1798:
if ((((namespace\__loadI64($l14 + 344)) === 0))) { goto B1806; }
namespace\f85($l0);
B1806:
if (((($l11 & 1) === 0))) { goto B1815; }
$l38 = (namespace\__loadI64($l14 + 392));
$l0 = (namespace\__loadI32($l14 + 384));
$l23 = $l0;
goto B1814;
B1815:
if ((((namespace\__loadI64($l14 + 400)) === 0))) { goto B1812; }
$l0 = (namespace\__loadI32($l14 + 384));
goto B1813;
B1814:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l38 === 0))) { goto B1832; }
$t487 = namespace\__loadF32($l23);
F1161::run($l1, $t487);
$l38 = (\is_int($v64 = $l38 + -1) ? $v64 : namespace\__add64($l38, -1));
$l23 = ($l23 + 4) & 0xFFFFFFFF;
continue 1;
}
B1832:
if ((((namespace\__loadI64($l14 + 400)) === 0))) { goto B1812; }
B1813:
namespace\f85($l0);
B1812:
$l40 = (int)(((namespace\__loadI64($l14 + 440)) !== 0));
$l32 = 0;
$l9 = 0.0;
goto B62;
B1797:
$t491 = namespace\__loadI32($l23);
$t492 = F123::run($l40, 65535, $t491, 65535);
F1160::run($l1, $t492);
namespace\__storeF32((namespace\f74(($l14 + 384) & 0xFFFFFFFF, 4, 4178815051)), $l47);
$l11 = (($l4 != (0.0))) ? 1 : $l11;
$l38 = (\is_int($v64 = $l38 + -1) ? $v64 : namespace\__add64($l38, -1));
$l23 = ($l23 + 4) & 0xFFFFFFFF;
continue 1;
}
B64:
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t494 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = (($l2 < 14)) ? $l2 : 0;
if (((($l23 ^ \PHP_INT_MIN) < ($t494 ^ \PHP_INT_MIN)))) { goto B1867; }
namespace\f48(2089407525, 2218);
namespace\__trap();
B1867:
$l32 = 1;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI328((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + $l23) & 0xFFFFFFFF), 1);
$l41 = 0.0;
if ((($l9 != (0.0)))) { goto B1881; }
F1329::run(($l14 + 192) & 0xFFFFFFFF, $l23, $l3, $l4, $l8);
if (($addr = $l14 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 1))) { goto B1881; }
$l40 = 0;
if (($addr = $l14 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l41 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
$l20 = $l4;
$l11 = 0;
goto B62;
B1881:
$l38 = (namespace\__loadI64($l3 + 16));
$t502 = namespace\__loadI64($l3 + 8);
$l19 = (($l38 < -6917529027641081856)) ? (((($l38 >> 56) & 255)) & 31) : $t502;
$l11 = (((($l23 + 4294967295) & 0xFFFFFFFF) < 13)) ? $l23 : 0;
$t503 = namespace\__loadI64($l0 + 32);
$l40 = ((int)(($l23 > 11))) | ((int)(($t503 === 0)));
$l38 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l38 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B1907; }
$l40 = 0;
$l20 = $l4;
goto B63;
B1907:
F120::run(($l14 + 264) & 0xFFFFFFFF, $l3, $l38);
$l38 = (namespace\__loadI64($l14 + 272));
$l23 = (namespace\__loadI32($l14 + 264));
if (((F82::run($l23)) & 1)) { continue 1; }
if (($l40 | ((int)(($l23 < 128))))) { goto B1922; }
F1330::run(($l14 + 176) & 0xFFFFFFFF, $l23);
if ((((namespace\__loadI648U($l14 + 176)) !== 0))) { goto B1922; }
F1318::run($l0, $l23);
B1922:
$t512 = F1308::run($l11, $l23);
$l20 = $l41 + ($l8 + ($l4 * (namespace\__fdiv(((float)($t512 & 65535)), (1000.0)))));
$l41 = (($l23 === 32)) ? ($l9 + $l20) : $l20;
continue 1;
}
B63:
$l32 = 0;
$l11 = 0;
B62:
if (($addr = $l1 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l38 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l19 = namespace\__sub64($l38, ($l16 & 4294967295));
if (((($l38 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B1942; }
$t515 = F1162::run($l1, $l8, $l9);
namespace\__storeI3216($l14 + 262, (F104::run($l1, namespace\__f32($l20), $l5, $l2, $t515, ((($l40) ? 4 : 0) | ($l10 & 1)) | (($l40) ? 8 : 0), 0.0, $l13)));
namespace\__storeI6416($l14 + 260, $l19);
namespace\__storeI32($l14 + 252, ($l11 & 1) ? $l15 : 4294967295);
namespace\__storeI32($l14 + 248, ($l16 & 0xFFFFFFFF));
namespace\__storeF32($l14 + 244, namespace\__f32($l41));
namespace\__storeF32($l14 + 240, namespace\__f32($l6));
namespace\__storeF64($l14 + 232, $l7);
namespace\__storeI32($l14 + 256, 0);
$l11 = (F1158::run($l1, ($l14 + 232) & 0xFFFFFFFF));
if ((($l2 < 14))) { goto B1961; }
if (((((namespace\__loadI328U($l1 + 242)) & 1) === 0))) { goto B1940; }
B1961:
if ((($l32 === 0))) { goto B1968; }
F128::run($l1, $l11, $l3);
goto B1940;
B1968:
$l38 = (namespace\__loadI64($l3 + 16));
$t523 = namespace\__loadI64($l3 + 8);
$l23 = (int)(($l38 < -6917529027641081856));
$l19 = ($l23) ? (((($l38 >> 56) & 255)) & 31) : $t523;
$l38 = $l19;
$t524 = namespace\__loadI32($l3);
$l32 = ($l23) ? $l3 : $t524;
$l23 = $l32;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l38 === 0))) { goto B1985; }
$l38 = (\is_int($v64 = $l38 + -1) ? $v64 : namespace\__add64($l38, -1));
$l0 = (namespace\__loadI328U($l23));
$l23 = ($l23 + 1) & 0xFFFFFFFF;
if ((($l0 <= 193))) { continue 1; }
break;
}
namespace\f97(($l14 + 552) & 0xFFFFFFFF, $l19);
namespace\__storeI64($l14 + 472, 0);
namespace\__storeI64($l14 + 464, $l19);
namespace\__storeI32($l14 + 456, $l32);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l23 = (F713::run(($l14 + 456) & 0xFFFFFFFF));
if ((($l23 === 1114112))) { goto B1984; }
if (((F82::run($l23)) & 1)) { continue 1; }
F1033::run(($l14 + 552) & 0xFFFFFFFF, $l23);
continue 1;
}
B1985:
$l38 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l14 + 472, $l38);
namespace\__storeI64($l14 + 464, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l14 + 456, (namespace\__loadI64($l3)));
if ((($l38 > 0))) { goto B2023; }
if ((($l38 !== -5764607523034234880))) { goto B2022; }
B2023:
namespace\f73(($l14 + 456) & 0xFFFFFFFF);
$l38 = (namespace\__loadI64($l14 + 472));
B2022:
$l19 = (namespace\__loadI64($l14 + 464));
$l23 = (namespace\__loadI32($l14 + 460));
$l3 = (namespace\__loadI32($l14 + 456));
goto B1983;
B1984:
F265::run($l14, ($l14 + 552) & 0xFFFFFFFF);
$l38 = (namespace\__loadI64($l14 + 16));
$l19 = (namespace\__loadI64($l14 + 8));
$l23 = (namespace\__loadI32($l14 + 4));
$l3 = (namespace\__loadI32($l14));
B1983:
namespace\__storeI32($l14 + 208, $l3);
namespace\__storeI32($l14 + 212, $l23);
namespace\__storeI64($l14 + 216, $l19);
namespace\__storeI64($l14 + 224, $l38);
F128::run($l1, $l11, ($l14 + 208) & 0xFFFFFFFF);
if ((($l38 > 0))) { goto B1941; }
goto B1940;
B1942:
namespace\f45(2089407525, 2328);
namespace\__trap();
B1941:
namespace\f64(($l14 + 208) & 0xFFFFFFFF);
B1940:
if ((($l40 === 0))) { goto B2067; }
$l23 = (namespace\__loadI32($l14 + 432));
$l38 = (namespace\__loadI64($l14 + 440));
F1163::run($l1, $l11, (($l38 === 0)) ? 1299072 : $l23, $l38);
if (((((int)(((namespace\__loadI64($l14 + 448)) === 0))) === 0))) { goto B2066; }
goto B2065;
B2067:
if (($addr = $l14 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) { goto B2065; }
$l23 = (namespace\__loadI32($l14 + 432));
B2066:
namespace\f85($l23);
B2065:
$__bloodpdfEngineG0 = ($l14 + 576) & 0xFFFFFFFF;
return $l11;
}
}
