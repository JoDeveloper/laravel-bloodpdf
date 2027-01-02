<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1693 {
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
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0.0;
$l41 = 0.0;
$l42 = 0.0;
$l43 = 0.0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l6 = ($__bloodpdfEngineG0 - 4688) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
namespace\__zero24($l6 + 456);
namespace\__storeI64($l6 + 448, 0);
namespace\__storeI64($l6 + 416, 0);
namespace\__storeI64($l6 + 424, 0);
namespace\__storeI64($l6 + 432, 0);
namespace\__storeI64($l6 + 440, 0);
namespace\__storeI64($l6 + 384, 0);
namespace\__storeI64($l6 + 392, 0);
namespace\__storeI64($l6 + 400, 0);
namespace\__storeI64($l6 + 408, 0);
if ((($l4 <= 48))) { goto B61; }
namespace\__fill($__bloodpdfEngineM, $l0, 0, 48);
namespace\__storeI328($l0 + 40, 1);
goto B60;
B61:
$l7 = (namespace\__loadI64($l1 + 2648));
$l8 = $l3;
if ((!(($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B98; }
$l9 = ($l1 + 2496) & 0xFFFFFFFF;
$l10 = (namespace\__loadI32($l1 + 2640));
$l11 = ($l10 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t5 = ((namespace\__loadI328U($l11 + 26)) + 4294967295) & 0xFFFFFFFF;
if ($t5 === 0) { goto B105; } elseif ($t5 === 1) { goto B107; } elseif ($t5 === 2) { goto B108; } else { goto B106; }
B108:
namespace\__fill($__bloodpdfEngineM, $l0, 0, 48);
namespace\__storeI328($l0 + 40, 1);
goto B60;
B107:
F526::run(($l6 + 24) & 0xFFFFFFFF, $l9, $l3);
namespace\__storeI64($l6 + 4328, (namespace\__loadI64($l6 + 40)));
namespace\__storeI64($l6 + 4320, (namespace\__loadI64($l6 + 32)));
namespace\__storeI64($l6 + 4312, (namespace\__loadI64($l6 + 24)));
F286::run(($l6 + 8) & 0xFFFFFFFF, $l9, $l3);
$l8 = (namespace\__loadI64($l6 + 8));
if (((($l8 & 255) === 1))) { goto B69; }
if ((((namespace\__loadI64($l1 + 736)) === 0))) { goto B97; }
$t13 = namespace\__loadI32($l1 + 728);
F1617::run($l0, $l2, ($l6 + 4312) & 0xFFFFFFFF, $t13);
if ((((namespace\__loadI64($l6 + 4328)) > 0))) { goto B68; }
goto B60;
B106:
namespace\__fill($__bloodpdfEngineM, $l0, 0, 48);
namespace\__storeI328($l0 + 40, 1);
goto B60;
B105:
$l12 = (namespace\__loadI328U($l11 + 27));
F906::run(($l6 + 360) & 0xFFFFFFFF, $l9, $l3);
$l13 = (namespace\__loadI64($l6 + 376));
namespace\__storeI64($l6 + 3992, $l13);
$l14 = (namespace\__loadI64($l6 + 368));
namespace\__storeI64($l6 + 3984, $l14);
namespace\__storeI32($l6 + 3980, (namespace\__loadI32($l6 + 364)));
$l15 = (namespace\__loadI32($l6 + 360));
namespace\__storeI32($l6 + 3976, $l15);
if (((((F1351::run(($l6 + 3976) & 0xFFFFFFFF)) & 1) === 0))) { goto B160; }
if ((($l13 < 1))) { goto B164; }
namespace\f64(($l6 + 3976) & 0xFFFFFFFF);
B164:
namespace\__fill($__bloodpdfEngineM, $l0, 0, 48);
namespace\__storeI328($l0 + 40, 1);
goto B60;
B160:
$l16 = 0;
$l17 = (namespace\__loadI64($l1 + 2432));
$l18 = (int)(!(($l8 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)));
if (($l18)) { goto B174; }
$l16 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B174:
$l8 = (namespace\__loadI64($l1 + 736));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B96; }
$l19 = (namespace\__loadI32($l1 + 728));
$l20 = ($l19 + ((($l16 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l21 = (namespace\__loadI328U($l20 + 3059));
if ((($l21 === 20))) { goto B189; }
if ((($l4 === 0))) { goto B188; }
if (((((namespace\__loadI328U($l20 + 3060)) & 6) !== 2))) { goto B188; }
B189:
if ((($l13 < 1))) { goto B203; }
namespace\f64(($l6 + 3976) & 0xFFFFFFFF);
B203:
namespace\__fill($__bloodpdfEngineM, $l0, 0, 48);
namespace\__storeI328($l0 + 40, 1);
goto B60;
B188:
$l22 = 0.0;
F138::run(($l6 + 3944) & 0xFFFFFFFF, $l20, 0.0);
F139::run(($l6 + 3912) & 0xFFFFFFFF, $l20);
F561::run(($l6 + 3880) & 0xFFFFFFFF, $l20, 0.0);
$l23 = (namespace\__loadF64($l6 + 3968));
$l24 = (namespace\__loadF64($l6 + 3952));
$l25 = $l23 + $l24;
$l26 = (namespace\__loadF64($l6 + 3936));
$l27 = 0.0;
$l28 = (namespace\__loadF64($l6 + 3904));
if (((((int)(($l28 >= (0.0)))) === 0))) { goto B224; }
$l27 = $l28;
if ((($l28 != (0.0)))) { goto B224; }
$l27 = 0.0;
B224:
$l28 = $l25 + $l26;
$l25 = (namespace\__loadF64($l6 + 3920));
$l29 = (namespace\__loadF64($l6 + 3888));
if (((((int)(($l29 >= (0.0)))) === 0))) { goto B237; }
$l22 = $l29;
if ((($l29 != (0.0)))) { goto B237; }
$l22 = 0.0;
B237:
$l28 = $l28 + $l25;
$l29 = $l27 + $l22;
$l30 = (($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $l14;
$l14 = (\is_int($v64 = $l30 + -4) ? $v64 : namespace\__add64($l30, -4));
if ((((1 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B250; }
$t48 = ($l14 & 0xFFFFFFFF);
if ($t48 === 0) { goto B256; } elseif ($t48 === 1) { goto B255; } else { goto B256; }
B256:
if (((namespace\f21((($l13 < -6917529027641081856)) ? (($l6 + 3976) & 0xFFFFFFFF) : $l15, 1056968, 4)))) { goto B250; }
if ((($l13 < 1))) { goto B263; }
namespace\f64(($l6 + 3976) & 0xFFFFFFFF);
B263:
if ((((namespace\__loadI328U($l20 + 1488)) !== 1))) { goto B269; }
$t54 = namespace\__loadI328U((($l20 + 3061) & 0xFFFFFFFF));
$t55 = namespace\__loadF64($l20 + 1472);
$l22 = (F563::run($t54, $t55, $l24, $l23, $l25, $l26));
goto B268;
B269:
$t57 = F1749::run($l2, $l20);
$t58 = namespace\__loadF64($l20 + 2832);
F1750::run(($l6 + 4312) & 0xFFFFFFFF, $l9, $l3, $l2, $t57, $t58);
$l22 = (namespace\__loadF64($l6 + 4336));
$t60 = namespace\__loadI32($l6 + 4312);
$t61 = namespace\__loadI64($l6 + 4320);
$t62 = namespace\__loadI64($l6 + 4328);
F1752::run($t60, $t61, $t62);
B268:
if ((((namespace\__loadI328U($l20 + 1560)) !== 1))) { goto B289; }
$t65 = namespace\__loadI328U((($l20 + 3061) & 0xFFFFFFFF));
$t66 = namespace\__loadF64($l20 + 1544);
$l27 = (F563::run($t65, $t66, $l24, $l23, $l25, $l26));
if ((($l22 < $l27))) { goto B289; }
if ((($l27 != $l27))) { goto B289; }
if ((($l22 == $l27))) { goto B301; }
$l22 = $l27;
goto B289;
B301:
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l27))[1]) | (\unpack('q', \pack('e', $l22))[1]))))[1];
B289:
if ((((namespace\__loadI328U($l20 + 1536)) !== 1))) { goto B309; }
$t73 = namespace\__loadI328U((($l20 + 3061) & 0xFFFFFFFF));
$t74 = namespace\__loadF64($l20 + 1520);
$l27 = (F563::run($t73, $t74, $l24, $l23, $l25, $l26));
if ((($l22 > $l27))) { goto B309; }
if ((($l27 != $l27))) { goto B309; }
if ((($l22 == $l27))) { goto B321; }
$l22 = $l27;
goto B309;
B321:
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l27))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
B309:
namespace\__storeI64($l0 + 24, 0);
namespace\__storeI64($l0 + 32, 0);
namespace\__storeI3216($l0 + 40, 256);
$l22 = $l29 + ($l28 + $l22);
namespace\__storeF64($l0 + 16, $l22);
namespace\__storeF64($l0 + 8, $l22);
namespace\__storeF64($l0, $l22);
goto B60;
B255:
if ((((namespace\f21((($l13 < -6917529027641081856)) ? (($l6 + 3976) & 0xFFFFFFFF) : $l15, 1059228, 5)) === 0))) { goto B249; }
if (((($l21 & 30) === 8))) { goto B249; }
goto B70;
B250:
if (((($l21 & 30) !== 8))) { goto B70; }
B249:
if ((($l13 < 1))) { goto B348; }
namespace\f64(($l6 + 3976) & 0xFFFFFFFF);
B348:
$l9 = 0;
if (($l18)) { goto B354; }
$l9 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B354:
if ((!(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B95; }
$l31 = 0.0;
$l20 = ($l19 + ((($l9 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F138::run(($l6 + 4632) & 0xFFFFFFFF, $l20, 0.0);
F139::run(($l6 + 4600) & 0xFFFFFFFF, $l20);
F561::run(($l6 + 4568) & 0xFFFFFFFF, $l20, 0.0);
$l32 = 0.0;
$l33 = 0.0;
$l12 = (namespace\__loadI328U($l20 + 3103));
if (($l12)) { goto B370; }
$l33 = (namespace\__loadF64($l20 + 2928));
$l31 = (namespace\__loadF64($l6 + 4656));
$l32 = (namespace\__loadF64($l6 + 4640));
B370:
$l34 = (namespace\__loadF64($l6 + 4576));
$l35 = (namespace\__loadF64($l6 + 4592));
F1565::run(($l6 + 4544) & 0xFFFFFFFF, $l1, $l3);
$l9 = (namespace\__loadI32($l6 + 4544));
$l8 = (namespace\__loadI64($l6 + 4552));
F975::run(($l6 + 4312) & 0xFFFFFFFF, $l1, $l3, (($l8 === 0)) ? 1299584 : $l9, $l8);
if ((((namespace\__loadI64($l6 + 4560)) === 0))) { goto B392; }
namespace\f80($l9);
B392:
$l9 = ($l6 + 4008) & 0xFFFFFFFF;
$l11 = ($l4 + 1) & 0xFFFFFFFF;
$l25 = 0.0;
$l8 = 0;
$l4 = (namespace\__loadI32($l6 + 4312));
$l7 = (namespace\__loadI64($l6 + 4320));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = ($l4 + (((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === $l8))) { goto B409; }
$t102 = namespace\__loadI32($l3);
F977::run(($l6 + 4200) & 0xFFFFFFFF, $l1, $l2, $t102, $l11);
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l22 = (namespace\__loadF64($l6 + 4200));
if ((($l25 > $l22))) { continue 1; }
if ((($l22 != $l22))) { continue 1; }
break;
}
$l25 = (($l25 == $l22)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l25))[1]))))[1]) : $l22;
continue 1;
B409:
break;
}
F576::run(($l6 + 4296) & 0xFFFFFFFF, ($l20 + 2768) & 0xFFFFFFFF);
F576::run(($l6 + 4280) & 0xFFFFFFFF, ($l20 + 2736) & 0xFFFFFFFF);
if ((($l12 === 0))) { goto B434; }
$t107 = namespace\__loadF64($l6 + 4296);
$t108 = namespace\__loadI328U($l6 + 4308);
$l23 = (F976::run($t107, $t108)) * (0.5);
$t110 = namespace\__loadF64($l6 + 4280);
$t111 = namespace\__loadI328U($l6 + 4292);
$l24 = (F976::run($t110, $t111)) * (0.5);
goto B433;
B434:
$l24 = (namespace\__loadF64($l6 + 4608));
$l23 = (namespace\__loadF64($l6 + 4624));
B433:
$l36 = 0;
$l37 = (namespace\__loadI64($l6 + 4528));
if ((($l37 !== 0))) { goto B453; }
F1755::run(($l6 + 4312) & 0xFFFFFFFF);
$l26 = $l24 + ($l23 + ($l31 + $l32));
$l27 = $l26;
if ((($l26 > $l25))) { goto B461; }
$l27 = $l26;
if ((($l25 != $l25))) { goto B461; }
if ((($l26 == $l25))) { goto B467; }
$l27 = $l25;
goto B461;
B467:
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) & (\unpack('q', \pack('e', $l26))[1]))))[1];
B461:
if (($l5 & 1)) { goto B74; }
if ((((namespace\__loadI328U($l20 + 1488)) !== 1))) { goto B74; }
$t123 = namespace\__loadI328U((($l20 + 3061) & 0xFFFFFFFF));
$t125 = F686::run((namespace\__loadF64($l20 + 1472)));
$t126 = F563::run($t123, $t125, $l32, $l31, $l24, $l23);
$l25 = $l26 + $t126;
if ((($l27 > $l25))) { goto B76; }
if ((($l25 != $l25))) { goto B76; }
$l22 = $l25;
if ((($l27 != $l25))) { goto B75; }
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) & (\unpack('q', \pack('e', $l27))[1]))))[1];
goto B75;
B453:
$l10 = (namespace\__loadI32($l6 + 4480));
$l3 = ($l10 + 8) & 0xFFFFFFFF;
$l13 = (namespace\__loadI64($l6 + 4488));
$l8 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B501; }
$t133 = namespace\__loadI64($l3);
$l7 = (\is_int($v64 = $l36 + $t133) ? $v64 : namespace\__add64($l36, $t133));
if (((($l7 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B94; }
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l3 = ($l3 + 40) & 0xFFFFFFFF;
$l36 = $l7;
continue 1;
}
B501:
$l4 = (namespace\__loadI328U($l20 + 3128));
$l3 = 0;
if ((($l12 === 0))) { goto B519; }
if ((((255 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B519; }
if (((((F979::run($l36, $l37)) & 1) === 0))) { goto B519; }
$t140 = namespace\__loadI32($l6 + 4432);
$l8 = (namespace\__loadI64($l6 + 4440));
$t142 = namespace\__loadI32($l6 + 4456);
$l7 = (namespace\__loadI64($l6 + 4464));
F980::run($l9, $l1, (($l13 === 0)) ? 1299584 : $l10, $l13, (($l8 === 0)) ? 1299584 : $t140, $l8, (($l7 === 0)) ? 1299584 : $t142, $l7, $l20, $l37, $l36, (int)((($l4 & 255) !== 0)));
$l3 = 1;
B519:
namespace\__storeI328($l6 + 4000, $l3);
namespace\__copy($__bloodpdfEngineM, ($l6 + 4200) & 0xFFFFFFFF, ($l6 + 4000) & 0xFFFFFFFF, 80);
if ((($l12 === 0))) { goto B92; }
if (((((namespace\__loadI328U($l6 + 4200)) & 255) === 0))) { goto B92; }
$l14 = (\is_int($v64 = $l37 + 1) ? $v64 : namespace\__add64($l37, 1));
if (((((int)(($l14 === 0))) === 0))) { goto B93; }
namespace\f45(18849389, 293);
namespace\__trap();
B98:
namespace\f48(1626380424, 12);
namespace\__trap();
B97:
namespace\f48(1285996029, 29);
namespace\__trap();
B96:
namespace\f48(1626380424, 73);
namespace\__trap();
B95:
namespace\f48(18849389, 6);
namespace\__trap();
B94:
namespace\f45(18849389, 243);
namespace\__trap();
B93:
$l3 = $l4 & 255;
$l38 = ($l3) ? 0 : $l37;
$l39 = ($l3) ? $l37 : 0;
$l27 = 0.0;
$l3 = (namespace\__loadI32($l6 + 4232));
$l17 = (namespace\__loadI64($l6 + 4240));
$l8 = 0;
$l26 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l7 = (\is_int($v64 = $l14 * $l8) ? $v64 : namespace\__mul64($l14, $l8));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l36 === $l8))) { goto B577; }
namespace\f20(($l6 + 48) & 0xFFFFFFFF, $l8, 0, $l14, 0);
if (((((int)(((namespace\__loadI64($l6 + 56)) === 0))) === 0))) { goto B91; }
$l30 = (namespace\__loadI64($l6 + 48));
$l13 = (\is_int($v64 = $l30 + $l39) ? $v64 : namespace\__add64($l30, $l39));
if (((($l13 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B90; }
if ((!(($l13 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B89; }
$l22 = (F981::run(($l3 + (namespace\__mul32((($l13 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF));
if ((($l27 > $l22))) { goto B593; }
if ((($l22 != $l22))) { goto B593; }
if ((($l27 == $l22))) { goto B600; }
$l27 = $l22;
goto B593;
B600:
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l27))[1]))))[1];
B593:
$l13 = (\is_int($v64 = $l7 + $l38) ? $v64 : namespace\__add64($l7, $l38));
if (((($l13 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B88; }
if ((!(($l13 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B87; }
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l7 = (\is_int($v64 = $l7 + $l14) ? $v64 : namespace\__add64($l7, $l14));
$l22 = (F981::run(($l3 + (namespace\__mul32((($l13 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF));
if ((($l26 > $l22))) { continue 1; }
if ((($l22 != $l22))) { continue 1; }
break;
}
$l26 = (($l26 == $l22)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l26))[1]))))[1]) : $l22;
continue 1;
B577:
break;
}
$l24 = $l26 * (0.5);
$l23 = $l27 * (0.5);
B92:
$l3 = ((F265::run($l37, 16, 37698779)) & 0xFFFFFFFF);
$l15 = 0;
$l4 = ((($l37 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF;
$l9 = (int)(($l4 === 0));
if (($l9)) { goto B634; }
namespace\__fill($__bloodpdfEngineM, $l3, 0, $l4);
B634:
namespace\__store24($l6 + 4176, $l37, $l37, $l3);
$l3 = ((F265::run($l37, 16, 37698779)) & 0xFFFFFFFF);
if (($l9)) { goto B647; }
namespace\__fill($__bloodpdfEngineM, $l3, 0, $l4);
B647:
namespace\__store24($l6 + 4152, $l37, $l37, $l3);
$l8 = (namespace\f266($l37, 8, 37698779));
namespace\__storeI64($l6 + 4144, $l37);
namespace\__storeI64($l6 + 4136, $l37);
namespace\__storeI6432($l6 + 4128, $l8);
namespace\__storeI32($l6 + 4132, 0);
$l8 = (namespace\f266($l37, 8, 37698779));
namespace\__storeI64($l6 + 4120, $l37);
namespace\__storeI64($l6 + 4112, $l37);
namespace\__storeI6432($l6 + 4104, $l8);
namespace\__storeI32($l6 + 4108, 0);
$l8 = (namespace\f266($l37, 8, 37698779));
namespace\__storeI64($l6 + 4096, $l37);
namespace\__storeI64($l6 + 4088, $l37);
namespace\__storeI6432($l6 + 4080, $l8);
namespace\__storeI32($l6 + 4084, 0);
$l22 = $l23 + ($l31 + $l32);
if ((((namespace\__loadI328U($l20 + 3104)) === 0))) { goto B675; }
$l15 = (int)(((namespace\__loadI328U((($l20 + 1488) & 0xFFFFFFFF))) !== 0));
B675:
$l26 = $l24 + $l22;
$l8 = (namespace\__loadI64($l6 + 4344));
$l7 = ((($l8 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN))) ? $l8 : $l37;
$l4 = 8;
$l3 = 0;
$l9 = 0;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === $l8))) { goto B690; }
$l10 = ((namespace\__loadI32($l6 + 4336)) + $l3) & 0xFFFFFFFF;
$l16 = (namespace\__loadI328U((($l10 + 16) & 0xFFFFFFFF)));
if ((($l16 === 2))) { goto B697; }
if ((($l16 !== 1))) { goto B695; }
$l22 = (namespace\__loadF64($l10));
if ((($l22 > (0.0)))) { goto B706; }
if (((($l15 & ((int)(($l22 >= (0.0))))) === 0))) { goto B695; }
B706:
$l13 = (namespace\__loadI64($l6 + 4160));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B85; }
$l10 = (namespace\__loadI32($l6 + 4152));
if ((((namespace\__loadI64($l6 + 4168)) !== 0))) { goto B696; }
namespace\__store24($l6 + 4664, 0, $l13, $l10);
F983::run(($l6 + 4664) & 0xFFFFFFFF, $l13, $l13, 37698779);
namespace\__storeI32($l6 + 4156, 0);
namespace\__storeI64($l6 + 4168, (namespace\__loadI64($l6 + 4680)));
namespace\__storeI64($l6 + 4160, (namespace\__loadI64($l6 + 4672)));
$l10 = (namespace\__loadI32($l6 + 4664));
namespace\__storeI32($l6 + 4152, $l10);
goto B696;
B697:
$l22 = (namespace\__loadF64((($l10 + 8) & 0xFFFFFFFF)));
if (((((int)(($l22 > (0.0)))) === 0))) { goto B695; }
$l13 = (namespace\__loadI64($l6 + 4184));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B86; }
$l10 = (namespace\__loadI32($l6 + 4176));
if ((((namespace\__loadI64($l6 + 4192)) !== 0))) { goto B696; }
namespace\__store24($l6 + 4664, 0, $l13, $l10);
F983::run(($l6 + 4664) & 0xFFFFFFFF, $l13, $l13, 37698779);
namespace\__storeI32($l6 + 4180, 0);
namespace\__storeI64($l6 + 4192, (namespace\__loadI64($l6 + 4680)));
namespace\__storeI64($l6 + 4184, (namespace\__loadI64($l6 + 4672)));
$l10 = (namespace\__loadI32($l6 + 4664));
namespace\__storeI32($l6 + 4176, $l10);
B696:
$l10 = ($l10 + $l4) & 0xFFFFFFFF;
namespace\__storeF64($l10, $l22);
namespace\__storeI64((($l10 + 4294967288) & 0xFFFFFFFF), 1);
B695:
$t202 = namespace\__loadI64($l6 + 4368);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t202 ^ \PHP_INT_MIN)))) { goto B769; }
$l10 = ((namespace\__loadI32($l6 + 4360)) + $l3) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l10 + 16) & 0xFFFFFFFF))) !== 1))) { goto B769; }
$l22 = (namespace\__loadF64($l10));
if (((((int)(($l22 > (0.0)))) === 0))) { goto B769; }
if ((!(($l8 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B84; }
$l16 = ((namespace\__loadI32($l6 + 4128)) + $l9) & 0xFFFFFFFF;
$l27 = (namespace\__loadF64($l16));
if ((($l27 > $l22))) { goto B784; }
if ((($l27 == $l22))) { goto B791; }
$l27 = $l22;
goto B784;
B791:
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l27))[1]))))[1];
B784:
namespace\__storeF64($l16, $l27);
$l16 = ((namespace\__loadI32($l6 + 4104)) + $l9) & 0xFFFFFFFF;
$l27 = (namespace\__loadF64($l16));
$l22 = (namespace\__loadF64($l10));
if ((($l27 > $l22))) { goto B800; }
if ((($l22 != $l22))) { goto B800; }
if ((($l27 == $l22))) { goto B811; }
$l27 = $l22;
goto B800;
B811:
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l27))[1]))))[1];
B800:
namespace\__storeF64($l16, $l27);
B769:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l4 = ($l4 + 16) & 0xFFFFFFFF;
$l3 = ($l3 + 24) & 0xFFFFFFFF;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 1;
}
B690:
$t220 = namespace\__loadF64($l6 + 4280);
$t221 = namespace\__loadI328U($l6 + 4292);
$l22 = (F976::run($t220, $t221));
$t223 = namespace\__loadI32($l6 + 4480);
$l8 = (namespace\__loadI64($l6 + 4488));
$t225 = namespace\__loadI32($l6 + 4504);
$l7 = (namespace\__loadI64($l6 + 4512));
$t227 = namespace\__loadF64($l6 + 4296);
$t228 = namespace\__loadI328U($l6 + 4308);
$t229 = F976::run($t227, $t228);
F982::run($l1, $l2, (($l8 === 0)) ? 1299584 : $t223, $l8, (($l7 === 0)) ? 1299584 : $t225, $l7, 0.0, $l33, $l12, $l15, $t229, $l22, ($l6 + 4200) & 0xFFFFFFFF, $l11, ($l6 + 4176) & 0xFFFFFFFF, ($l6 + 4152) & 0xFFFFFFFF, ($l6 + 4128) & 0xFFFFFFFF, ($l6 + 4104) & 0xFFFFFFFF, ($l6 + 4080) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l6 + 4200)) !== 1))) { goto B842; }
F989::run(($l6 + 4200) & 0xFFFFFFFF);
B842:
$l8 = 0;
$l16 = (namespace\__loadI32($l6 + 4080));
$l10 = (namespace\__loadI32($l6 + 4152));
$l39 = (namespace\__loadI64($l6 + 4160));
$l11 = (namespace\__loadI32($l6 + 4176));
$l36 = (namespace\__loadI64($l6 + 4184));
$l2 = (namespace\__loadI32($l6 + 4104));
$l9 = (namespace\__loadI32($l6 + 4128));
$l4 = (namespace\__loadI32($l6 + 4384));
$l14 = (namespace\__loadI64($l6 + 4392));
$l13 = (namespace\__loadI64($l6 + 4528));
$l40 = 0.0;
$l41 = 0.0;
$l42 = 0.0;
$l29 = 0.0;
$l43 = 0.0;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = ($l4 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l7 = ((($l14 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l8 : $l14;
$l30 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === $l8))) { goto B887; }
if ((($l7 !== $l8))) { goto B886; }
$l8 = $l30;
goto B883;
B887:
namespace\f80($l16);
namespace\f80($l2);
namespace\f80($l9);
if ((((namespace\__loadI64($l6 + 4168)) === 0))) { goto B898; }
namespace\f80($l10);
B898:
if ((((namespace\__loadI64($l6 + 4192)) === 0))) { goto B904; }
namespace\f80($l11);
B904:
F1755::run(($l6 + 4312) & 0xFFFFFFFF);
if (((((int)(($l41 > (0.001)))) === 0))) { goto B875; }
$l22 = 0.0;
if (((((int)(($l41 < (100.0)))) === 0))) { goto B914; }
if (((((int)(($l42 > (0.001)))) === 0))) { goto B914; }
if (((((int)(($l41 < (99.999)))) === 0))) { goto B914; }
$l22 = $l42 * (namespace\__fdiv((100.0), ((100.0) - $l41)));
B914:
if ((($l22 > $l40))) { goto B876; }
if ((($l40 != $l40))) { goto B876; }
if ((($l22 == $l40))) { goto B882; }
$l22 = $l40;
goto B876;
B886:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l1 = (namespace\__loadI328U($l3));
$l3 = ($l3 + 1) & 0xFFFFFFFF;
if (($l1)) { continue 1; }
break;
}
$l7 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
B883:
if ((!(($l7 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN)))) { goto B83; }
$l1 = ($l7 & 0xFFFFFFFF);
$l3 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$l22 = (namespace\__loadF64((($l9 + $l3) & 0xFFFFFFFF)));
$l27 = $l22;
$l28 = (namespace\__loadF64((($l2 + $l3) & 0xFFFFFFFF)));
if ((($l22 > $l28))) { goto B949; }
$l27 = $l22;
if ((($l28 != $l28))) { goto B949; }
if ((($l22 == $l28))) { goto B957; }
$l27 = $l28;
goto B949;
B957:
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l28))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
B949:
if ((!(($l7 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B82; }
$l17 = (\is_int($v64 = $l17 + 1) ? $v64 : namespace\__add64($l17, 1));
$l1 = ($l1 << (4 & 31)) & 0xFFFFFFFF;
$l15 = ($l11 + $l1) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l15)))) { goto B970; }
if ((!(($l7 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN)))) { goto B81; }
$l3 = ($l10 + $l1) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l3)) !== 1))) { goto B968; }
$l27 = $l22;
$l28 = (namespace\__loadF64($l3 + 8));
if ((($l22 > $l28))) { goto B968; }
$l27 = $l22;
if ((($l28 != $l28))) { goto B968; }
if ((($l22 == $l28))) { goto B969; }
$l27 = $l28;
goto B968;
B970:
$l28 = (100.0) - $l41;
if (((((int)(($l28 >= (0.0)))) === 0))) { goto B996; }
if ((($l28 != (0.0)))) { goto B995; }
B996:
$l28 = 0.0;
B995:
$l29 = $l29 + $l27;
$l43 = $l43 + $l22;
$l22 = (namespace\f290((namespace\__loadF64($l15 + 8)), 0.0, $l28));
$l41 = $l41 + $l22;
if (((((int)(($l27 > (0.0)))) === 0))) { continue 1; }
if (((((int)(($l22 > (0.001)))) === 0))) { continue 1; }
$t279 = namespace\__loadF64((($l16 + $l3) & 0xFFFFFFFF));
$l27 = $l27 - $t279;
if (((((int)(($l27 >= (0.0)))) === 0))) { goto B1016; }
if ((($l27 != (0.0)))) { goto B1015; }
B1016:
$l27 = 0.0;
B1015:
$l22 = (namespace\__fdiv((100.0), $l22)) * $l27;
if ((($l40 > $l22))) { continue 1; }
if ((($l22 != $l22))) { continue 1; }
$l40 = (($l40 == $l22)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l40))[1]))))[1]) : $l22;
continue 1;
B969:
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l28))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
B968:
$l42 = $l42 + $l27;
$l29 = $l29 + $l27;
$l43 = $l43 + $l22;
continue 1;
B882:
break;
}
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l40))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
B876:
if ((($l29 > $l22))) { goto B875; }
if ((($l22 != $l22))) { goto B875; }
if ((($l29 == $l22))) { goto B1049; }
$l29 = $l22;
goto B875;
B1049:
$l29 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l29))[1]))))[1];
B875:
$l22 = (($l17 === 0)) ? (0.0) : ($l33 * (namespace\__u64tof(((\is_int($v64 = $l17 + 1) ? $v64 : namespace\__add64($l17, 1))))));
$l28 = $l26 + ($l43 + $l22);
if ((($l28 > $l25))) { goto B1057; }
if ((($l25 != $l25))) { goto B1057; }
if ((($l28 == $l25))) { goto B1064; }
$l28 = $l25;
goto B1057;
B1064:
$l28 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) & (\unpack('q', \pack('e', $l28))[1]))))[1];
B1057:
$l27 = $l28;
$l22 = $l26 + ($l22 + $l29);
if ((($l28 > $l22))) { goto B1073; }
$l27 = $l28;
if ((($l22 != $l22))) { goto B1073; }
if ((($l28 == $l22))) { goto B1080; }
$l27 = $l22;
goto B1073;
B1080:
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l28))[1]))))[1];
B1073:
if (($l5 & 1)) { goto B78; }
if ((((namespace\__loadI328U($l20 + 1488)) !== 1))) { goto B78; }
$t296 = namespace\__loadI328U((($l20 + 3061) & 0xFFFFFFFF));
$t298 = F686::run((namespace\__loadF64($l20 + 1472)));
$t299 = F563::run($t296, $t298, $l32, $l31, $l24, $l23);
$l27 = $l26 + $t299;
if ((($l28 > $l27))) { goto B80; }
if ((($l27 != $l27))) { goto B80; }
$l22 = $l27;
if ((($l28 != $l27))) { goto B79; }
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l27))[1]) & (\unpack('q', \pack('e', $l28))[1]))))[1];
goto B79;
B91:
namespace\f45(18849389, 327);
namespace\__trap();
B90:
namespace\f45(18849389, 326);
namespace\__trap();
B89:
namespace\f48(18849389, 322);
namespace\__trap();
B88:
namespace\f45(18849389, 339);
namespace\__trap();
B87:
namespace\f48(18849389, 335);
namespace\__trap();
B86:
namespace\f48(18849389, 433);
namespace\__trap();
B85:
namespace\f48(18849389, 469);
namespace\__trap();
B84:
namespace\f48(18849389, 508);
namespace\__trap();
B83:
namespace\f48(18849389, 593);
namespace\__trap();
B82:
namespace\f48(18849389, 604);
namespace\__trap();
B81:
namespace\f48(18849389, 610);
namespace\__trap();
B80:
$l22 = $l28;
B79:
if ((($l22 > $l27))) { goto B1143; }
if ((($l27 != $l27))) { goto B1143; }
if ((($l22 != $l27))) { goto B77; }
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l27))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
goto B77;
B1143:
$l27 = $l22;
goto B77;
B78:
$l22 = $l28;
B77:
if ((((namespace\__loadI328U($l20 + 1560)) !== 1))) { goto B1159; }
$t308 = namespace\__loadI328U((($l20 + 3061) & 0xFFFFFFFF));
$t309 = namespace\__loadF64($l20 + 1544);
$t310 = F563::run($t308, $t309, $l32, $l31, $l24, $l23);
$l25 = $l26 + $t310;
if ((($l27 < $l25))) { goto B1163; }
if ((($l25 != $l25))) { goto B1163; }
if ((($l27 == $l25))) { goto B1172; }
$l27 = $l25;
goto B1163;
B1172:
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) | (\unpack('q', \pack('e', $l27))[1]))))[1];
B1163:
$l25 = $l22;
if ((($l22 > $l27))) { goto B1158; }
$l25 = $l22;
if ((($l27 != $l27))) { goto B1158; }
if ((($l22 != $l27))) { goto B1159; }
$l25 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l27))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
goto B1158;
B1159:
$l25 = $l27;
B1158:
if ((((namespace\__loadI328U($l20 + 1536)) === 1))) { goto B72; }
goto B71;
B76:
$l22 = $l27;
B75:
if ((($l22 > $l25))) { goto B1200; }
if ((($l25 != $l25))) { goto B1200; }
if ((($l22 == $l25))) { goto B1205; }
$l27 = $l25;
goto B73;
B1205:
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
goto B73;
B1200:
$l27 = $l22;
goto B73;
B74:
$l22 = $l27;
B73:
if ((((namespace\__loadI328U($l20 + 1560)) !== 1))) { goto B1220; }
$t324 = namespace\__loadI328U((($l20 + 3061) & 0xFFFFFFFF));
$t325 = namespace\__loadF64($l20 + 1544);
$t326 = F563::run($t324, $t325, $l32, $l31, $l24, $l23);
$l25 = $l26 + $t326;
if ((($l27 < $l25))) { goto B1224; }
if ((($l25 != $l25))) { goto B1224; }
if ((($l27 == $l25))) { goto B1233; }
$l27 = $l25;
goto B1224;
B1233:
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) | (\unpack('q', \pack('e', $l27))[1]))))[1];
B1224:
$l25 = $l22;
if ((($l22 > $l27))) { goto B1219; }
$l25 = $l22;
if ((($l27 != $l27))) { goto B1219; }
if ((($l22 != $l27))) { goto B1220; }
$l25 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l27))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
goto B1219;
B1220:
$l25 = $l27;
B1219:
if ((((namespace\__loadI328U($l20 + 1536)) !== 1))) { goto B71; }
B72:
$t335 = namespace\__loadI328U((($l20 + 3061) & 0xFFFFFFFF));
$t336 = namespace\__loadF64($l20 + 1520);
$t337 = F563::run($t335, $t336, $l32, $l31, $l24, $l23);
$l27 = $l26 + $t337;
if ((($l22 > $l27))) { goto B1259; }
if ((($l27 != $l27))) { goto B1259; }
$l26 = $l27;
if ((($l22 != $l27))) { goto B1258; }
$l26 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l27))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
goto B1258;
B1259:
$l26 = $l22;
B1258:
if ((($l25 > $l27))) { goto B1276; }
if ((($l27 != $l27))) { goto B1276; }
if ((($l25 == $l27))) { goto B1281; }
$l22 = $l26;
$l25 = $l27;
goto B71;
B1281:
$l25 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l27))[1]) & (\unpack('q', \pack('e', $l25))[1]))))[1];
B1276:
$l22 = $l26;
B71:
$l27 = 0.0;
$l26 = 0.0;
if (((((int)(($l34 >= (0.0)))) === 0))) { goto B1294; }
$l26 = $l34;
if ((($l34 != (0.0)))) { goto B1294; }
$l26 = 0.0;
B1294:
if (((((int)(($l35 >= (0.0)))) === 0))) { goto B1302; }
$l27 = $l35;
if ((($l35 != (0.0)))) { goto B1302; }
$l27 = 0.0;
B1302:
namespace\__storeI64($l0 + 24, 0);
$l27 = $l27 + $l26;
$l22 = $l27 + $l22;
namespace\__storeF64($l0 + 16, $l22);
namespace\__storeF64($l0 + 8, $l27 + $l25);
namespace\__storeF64($l0, $l22);
namespace\__storeI64($l0 + 32, 0);
namespace\__storeI3216($l0 + 40, 256);
goto B60;
B70:
if (($l5 & 1)) { goto B1320; }
if ((((namespace\__loadI328U($l20 + 1488)) !== 1))) { goto B1320; }
$l21 = (namespace\__loadI328U((($l20 + 1560) & 0xFFFFFFFF)));
if ((($l21 === 2))) { goto B1327; }
if ((($l21 !== 3))) { goto B1326; }
if ((((namespace\__loadF64((($l20 + 1552) & 0xFFFFFFFF))) == (0.0)))) { goto B1326; }
B1327:
if ((($l30 !== 3))) { goto B1338; }
if ((((namespace\f21((($l13 < -6917529027641081856)) ? (($l6 + 3976) & 0xFFFFFFFF) : $l15, 1057409, 3)) === 0))) { goto B1320; }
B1338:
if (((F1292::run(($l6 + 3976) & 0xFFFFFFFF, $l12)) & 1)) { goto B1320; }
B1326:
if ((($l13 < 1))) { goto B1349; }
namespace\f64(($l6 + 3976) & 0xFFFFFFFF);
B1349:
$l22 = (namespace\__loadF64($l20 + 1472));
$l3 = (namespace\__loadI328U((($l20 + 3061) & 0xFFFFFFFF)));
namespace\__storeI64($l0 + 24, 0);
namespace\__storeI64($l0 + 32, 0);
namespace\__storeI3216($l0 + 40, 256);
$t364 = F686::run($l22);
$t365 = F563::run($l3, $t364, $l24, $l23, $l25, $l26);
$l22 = $l29 + ($l28 + $t365);
namespace\__storeF64($l0 + 16, $l22);
namespace\__storeF64($l0 + 8, $l22);
namespace\__storeF64($l0, $l22);
goto B60;
B1320:
if (((((F1292::run(($l6 + 3976) & 0xFFFFFFFF, $l12)) & 1) === 0))) { goto B1369; }
if ((($l13 < 1))) { goto B1373; }
namespace\f64(($l6 + 3976) & 0xFFFFFFFF);
B1373:
F1387::run(($l6 + 1344) & 0xFFFFFFFF, $l9, $l3, 0);
$l22 = (namespace\__loadF64($l20 + 2952));
$l27 = (namespace\__loadF64($l6 + 3864));
$l27 = (($l22 > (0.001))) ? $l22 : ((($l27 > (0.001))) ? $l27 : (2.0));
$l1 = (namespace\__loadI328U($l6 + 3873));
$l3 = (namespace\__loadI328U($l6 + 3872));
$l4 = (namespace\__loadI328U($l6 + 3874));
if ((($l4 !== 1))) { goto B1394; }
if (($l3 & 1)) { goto B1394; }
if (((($l1 & 1) === 0))) { goto B1393; }
B1394:
if (((($l3 & 1) === 0))) { goto B1404; }
$l22 = (namespace\__loadF64($l6 + 3848));
if ((($l22 > (0.0)))) { goto B1392; }
B1404:
$l22 = 225.0;
if (((($l1 & 1) === 0))) { goto B1390; }
$l22 = 225.0;
$l31 = (namespace\__loadF64($l6 + 3856));
if (((((int)(($l31 > (0.0)))) === 0))) { goto B1391; }
$l22 = ($l4) ? ($l27 * $l31) : (225.0);
goto B1391;
B1393:
F1388::run(($l6 + 1344) & 0xFFFFFFFF);
$l22 = 0.0;
$l31 = 0.0;
goto B1388;
B1392:
if (((($l1 & 1) === 0))) { goto B1390; }
$l31 = (namespace\__loadF64($l6 + 3856));
B1391:
if ((($l31 > (0.0)))) { goto B1389; }
B1390:
$l31 = ($l4) ? (namespace\__fdiv($l22, $l27)) : (112.5);
F1388::run(($l6 + 1344) & 0xFFFFFFFF);
goto B1388;
B1389:
F1388::run(($l6 + 1344) & 0xFFFFFFFF);
B1388:
$t386 = F1756::run($l20, $l22, $l31, $l27, 0, 0.0, 0, 0.0, ($l6 + 3944) & 0xFFFFFFFF, ($l6 + 3912) & 0xFFFFFFFF);
F1757::run($l0, $l20, $t386, $l24, $l23, $l25, $l26, $l28 + $l29);
goto B60;
B1369:
if (((((F1295::run(($l6 + 3976) & 0xFFFFFFFF)) & 1) === 0))) { goto B1449; }
$l1 = (namespace\f63(1222304, ($l6 + 3976) & 0xFFFFFFFF));
if ((($l13 < 1))) { goto B1455; }
namespace\f64(($l6 + 3976) & 0xFFFFFFFF);
B1455:
$t391 = namespace\__loadI32($l20 + 1976);
$t392 = namespace\__loadI64((($l20 + 1984) & 0xFFFFFFFF));
$t393 = namespace\__loadI3216U($l20 + 3036);
$t394 = namespace\__loadI328U($l20 + 3073);
$l4 = (F1239::run($l2, $t391, $t392, $t393, $t394, 100.0));
$l22 = (namespace\__loadF64($l20 + 2832));
$l27 = (($l22 > (0.0))) ? $l22 : (10.0);
$l22 = 64.0;
$t397 = $l1;
if ($t397 === 0) { goto B1474; } elseif ($t397 === 1) { goto B1473; } elseif ($t397 === 2) { goto B1446; } elseif ($t397 === 3) { goto B1472; } elseif ($t397 === 4) { goto B1471; } else { goto B1470; }
B1474:
F285::run(($l6 + 448) & 0xFFFFFFFF, $l9, $l3, 1247072);
if (((namespace\__loadI328U($l6 + 448)))) { goto B1448; }
$l7 = 0;
$l8 = 4;
$l1 = 0;
$l5 = 1050546;
goto B1447;
B1473:
$l3 = (F1363::run($l9, $l3, 1239680, 20));
$t401 = namespace\__loadF64($l20 + 2848);
$t402 = namespace\__loadI328U($l20 + 3126);
$t403 = namespace\__loadI328U($l20 + 3127);
$l22 = (F1250::run($l2, $l4, 1222232, $l27, $t401, $t402, $t403));
$l22 = ((($l22 > (1.0))) ? $l22 : ($l27 * (0.6))) * ((float)$l3);
goto B1446;
B1472:
$l22 = $l27 * (10.0);
goto B1446;
B1471:
$l22 = $l27 * (5.0);
goto B1446;
B1470:
$l22 = 120.0;
goto B1446;
B1449:
$l12 = 0;
$l14 = (\is_int($v64 = $l30 + -2) ? $v64 : namespace\__add64($l30, -2));
if ((((1 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B1508; }
$t406 = ($l14 & 0xFFFFFFFF);
if ($t406 === 0) { goto B1512; } elseif ($t406 === 1) { goto B1513; } else { goto B1512; }
B1513:
if (((namespace\f21((($l13 < -6917529027641081856)) ? (($l6 + 3976) & 0xFFFFFFFF) : $l15, 1057409, 3)))) { goto B1508; }
if ((($l13 < 1))) { goto B1520; }
namespace\f64(($l6 + 3976) & 0xFFFFFFFF);
B1520:
F285::run(($l6 + 384) & 0xFFFFFFFF, $l9, $l3, 1223744);
if (((namespace\__loadI328U($l6 + 384)))) { goto B1527; }
$l7 = 0;
$l4 = 0;
$l5 = 1098293;
$l8 = 0;
goto B1526;
B1527:
$l8 = (namespace\__loadI64($l6 + 408));
$l7 = (namespace\__loadI64($l6 + 400));
$l4 = (namespace\__loadI32($l6 + 396));
$l5 = (namespace\__loadI32($l6 + 392));
B1526:
namespace\__storeI64($l6 + 1280, $l7);
namespace\__storeI32($l6 + 1276, $l4);
namespace\__storeI32($l6 + 1272, $l5);
namespace\__storeI64($l6 + 1288, $l8);
F1692::run(($l6 + 344) & 0xFFFFFFFF, $l9, $l3, 1247936);
$l7 = (namespace\__loadI64($l6 + 344));
$l22 = (namespace\__loadF64($l6 + 352));
F1692::run(($l6 + 328) & 0xFFFFFFFF, $l9, $l3, 1241232);
$l13 = (namespace\__loadI64($l6 + 336));
$l14 = (namespace\__loadI64($l6 + 328));
F1758::run(($l6 + 4312) & 0xFFFFFFFF, $l1, ($l6 + 1272) & 0xFFFFFFFF);
if ((($l8 < 1))) { goto B1561; }
namespace\f64(($l6 + 1272) & 0xFFFFFFFF);
B1561:
if ((((namespace\__loadI328U($l6 + 4312)) !== 1))) { goto B1566; }
$l27 = (namespace\__loadF64($l6 + 4328));
$l32 = (namespace\__loadF64($l6 + 4320));
$l31 = (namespace\__loadF64($l20 + 2952));
if ((($l31 > (0.001)))) { goto B1574; }
if (((((namespace\__loadI328U($l6 + 4336)) & 255) !== 1))) { goto B1579; }
$l31 = (namespace\__loadF64($l6 + 4344));
goto B1574;
B1579:
$l31 = (($l27 > (0.001))) ? (namespace\__fdiv($l32, $l27)) : (1.0);
B1574:
$t430 = F1756::run($l20, $l32, $l27, $l31, $l7, $l22, $l14, \unpack('e', \pack('q', $l13))[1], ($l6 + 3944) & 0xFFFFFFFF, ($l6 + 3912) & 0xFFFFFFFF);
F1757::run($l0, $l20, $t430, $l24, $l23, $l25, $l26, $l28 + $l29);
goto B60;
B1566:
F1746::run(($l6 + 1216) & 0xFFFFFFFF, $l1, $l2, $l3, $l20);
$l27 = (namespace\__loadF64($l6 + 1216));
F1759::run(($l6 + 1216) & 0xFFFFFFFF);
namespace\f562(($l6 + 312) & 0xFFFFFFFF, ($l20 + 1472) & 0xFFFFFFFF, 0.0);
if ((((namespace\__loadI64($l6 + 312)) !== 1))) { goto B1599; }
$t434 = namespace\__loadI328U((($l20 + 3061) & 0xFFFFFFFF));
$t435 = namespace\__loadI64($l6 + 320);
$l22 = (F563::run($t434, \unpack('e', \pack('q', $t435))[1], $l24, $l23, $l25, $l26));
goto B1598;
B1599:
$l22 = ((($l7 & 255) === 0)) ? $l27 : $l22;
B1598:
$t437 = F564::run($l20, $l22, 0.0, $l24, $l23, $l25, $l26);
F1757::run($l0, $l20, $t437, $l24, $l23, $l25, $l26, $l28 + $l29);
goto B60;
B1512:
$l12 = (int)(((namespace\f21((($l13 < -6917529027641081856)) ? (($l6 + 3976) & 0xFFFFFFFF) : $l15, 1053564, 2)) === 0));
B1508:
if ((($l13 < 1))) { goto B1618; }
namespace\f64(($l6 + 3976) & 0xFFFFFFFF);
B1618:
if (($l12)) { goto B1628; }
$l15 = (namespace\__loadI328U($l20 + 3059));
if ((($l15 !== 13))) { goto B1627; }
B1628:
$l5 = ($l4 + 1) & 0xFFFFFFFF;
$l3 = ($l11 + 4) & 0xFFFFFFFF;
$l22 = 0.0;
$l8 = 0;
$l27 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = (namespace\__loadI32($l3));
if ((($l3 === 4294967295))) { goto B1641; }
if ((!(($l3 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B1624; }
$l4 = ($l10 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l4 + 26)) !== 1))) { goto B1650; }
F977::run(($l6 + 4312) & 0xFFFFFFFF, $l1, $l2, $l3, $l5);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
if ((($l8 === 0))) { goto B1625; }
$t449 = namespace\__loadF64($l6 + 4312);
$l27 = $l27 + $t449;
$t450 = namespace\__loadF64($l6 + 4320);
$l22 = $l22 + $t450;
B1650:
$l3 = ($l4 + 8) & 0xFFFFFFFF;
continue 1;
}
B1641:
$l26 = 0.0;
if ((($l8 === 0))) { goto B1669; }
if (((namespace\__loadI328U($l20 + 3103)))) { goto B1669; }
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
if ((($l8 === 0))) { goto B1626; }
$l26 = (namespace\__loadF64($l20 + 2928)) * (namespace\__u64tof($l8));
B1669:
namespace\__zero24($l0 + 24);
namespace\__storeI64($l0 + 16, 0);
namespace\__storeF64($l0 + 8, $l29 + ($l28 + ($l22 + $l26)));
namespace\__storeF64($l0, $l29 + ($l28 + ($l27 + $l26)));
goto B60;
B1627:
$l12 = $l15 & 30;
if ((($l12 !== 4))) { goto B1623; }
if ((((namespace\__loadI328U($l20 + 3094)) > 1))) { goto B1623; }
namespace\__storeI3216($l6 + 1214, 1);
$l23 = 0.0;
$l13 = 0;
$l14 = 0;
$l27 = 0.0;
$l26 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l22 = $l23;
$l16 = ((($l6 + 1214) & 0xFFFFFFFF) + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 3))) { goto B1708; }
$t460 = namespace\__loadI328U($l16);
F1760::run(($l6 + 4312) & 0xFFFFFFFF, $l1, $l2, $l3, $t460);
if ((((namespace\__loadI328U($l6 + 4312)) !== 1))) { goto B1715; }
$l25 = (namespace\__loadF64($l6 + 4320));
if ((($l22 > $l25))) { goto B1707; }
if ((($l25 != $l25))) { goto B1707; }
$l23 = $l25;
if ((($l22 != $l25))) { goto B1706; }
$l23 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
goto B1706;
B1715:
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l16 = ($l16 + 1) & 0xFFFFFFFF;
continue 1;
}
B1708:
$l15 = ($l4 + 1) & 0xFFFFFFFF;
$l3 = ($l11 + 4) & 0xFFFFFFFF;
$l16 = ($l8 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = (namespace\__loadI32($l3));
if ((($l3 === 4294967295))) { goto B1748; }
$l8 = $l3;
if ((!(($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B1747; }
$l4 = ($l10 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t471 = ((namespace\__loadI328U($l4 + 26)) + 4294967295) & 0xFFFFFFFF;
if ($t471 === 0) { goto B1756; } elseif ($t471 === 1) { goto B1757; } else { goto B1741; }
B1757:
F526::run(($l6 + 120) & 0xFFFFFFFF, $l9, $l3);
$l8 = (namespace\__loadI64($l6 + 136));
namespace\__storeI64($l6 + 568, $l8);
namespace\__storeI64($l6 + 560, (namespace\__loadI64($l6 + 128)));
namespace\__storeI64($l6 + 552, (namespace\__loadI64($l6 + 120)));
$l11 = (F1566::run(($l6 + 552) & 0xFFFFFFFF));
if ((($l8 < 1))) { goto B1773; }
namespace\f64(($l6 + 552) & 0xFFFFFFFF);
B1773:
if (($l11 & 1)) { goto B1741; }
F1761::run(($l6 + 4312) & 0xFFFFFFFF, $l1, $l2, $l3);
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
if ((($l14 === 0))) { goto B1746; }
$l23 = (namespace\__loadF64($l6 + 4320));
$l25 = (namespace\__loadF64($l6 + 4312));
if ((($l22 > $l25))) { goto B1742; }
if ((($l25 != $l25))) { goto B1742; }
if ((($l22 != $l25))) { goto B1743; }
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
goto B1742;
B1756:
F906::run(($l6 + 96) & 0xFFFFFFFF, $l9, $l3);
$l13 = (namespace\__loadI64($l6 + 112));
namespace\__storeI64($l6 + 544, $l13);
namespace\__storeI64($l6 + 536, (namespace\__loadI64($l6 + 104)));
namespace\__storeI64($l6 + 528, (namespace\__loadI64($l6 + 96)));
$l11 = (F1351::run(($l6 + 528) & 0xFFFFFFFF));
if ((($l13 < 1))) { goto B1807; }
namespace\f64(($l6 + 528) & 0xFFFFFFFF);
B1807:
if (($l11 & 1)) { goto B1741; }
$l11 = 0;
if ((!(($l8 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B1815; }
$l11 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B1815:
if ((($l11 >= $l16))) { goto B1745; }
$l11 = ($l19 + ((($l11 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l11 + 3059)) === 20))) { goto B1741; }
if (((((namespace\__loadI328U($l11 + 3060)) & 6) === 2))) { goto B1741; }
F977::run(($l6 + 4312) & 0xFFFFFFFF, $l1, $l2, $l3, $l15);
$l12 = (namespace\__loadI328U($l11 + 2064));
if ((($l12 === 9))) { goto B1833; }
$l25 = (namespace\__loadF64($l6 + 4312));
if ((($l12 === 1))) { goto B1840; }
$l23 = (namespace\__loadF64($l6 + 4320));
goto B1832;
B1840:
F138::run(($l6 + 1176) & 0xFFFFFFFF, $l11, 0.0);
F139::run(($l6 + 1144) & 0xFFFFFFFF, $l11);
F561::run(($l6 + 4312) & 0xFFFFFFFF, $l11, 0.0);
$l24 = (namespace\__loadF64($l6 + 1200));
$l31 = (namespace\__loadF64($l6 + 1184));
$l32 = (namespace\__loadF64($l6 + 1168));
$l23 = ($l24 + $l31) + $l32;
$l34 = 0.0;
$l43 = (namespace\__loadF64($l6 + 4336));
if (((((int)(($l43 >= (0.0)))) === 0))) { goto B1858; }
$l34 = $l43;
if ((($l43 != (0.0)))) { goto B1858; }
$l34 = 0.0;
B1858:
$l43 = (namespace\__loadF64($l6 + 1152));
$l35 = $l23 + $l43;
$l23 = (namespace\__loadF64($l6 + 4320));
if (((((int)(($l23 >= (0.0)))) === 0))) { goto B1872; }
if ((($l23 != (0.0)))) { goto B1871; }
B1872:
$l23 = 0.0;
B1871:
$l34 = $l34 + $l23;
$l12 = (namespace\__loadI328U((($l11 + 3061) & 0xFFFFFFFF)));
$t514 = namespace\__loadF64($l11 + 2048);
$t515 = F563::run($l12, $t514, $l31, $l24, $l43, $l32);
$t516 = F564::run($l11, $t515, 0.0, $l31, $l24, $l43, $l32);
$l23 = $l34 + ($l35 + $t516);
if ((((namespace\__loadF64($l11 + 2888)) != (0.0)))) { goto B1891; }
if ((($l25 > $l23))) { goto B1832; }
if ((($l23 != $l23))) { goto B1832; }
if ((($l25 != $l23))) { goto B1890; }
$l25 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l23))[1]) & (\unpack('q', \pack('e', $l25))[1]))))[1];
goto B1832;
B1891:
if ((((namespace\__loadI328U($l11 + 1536)) !== 1))) { goto B1904; }
$t524 = namespace\__loadF64($l11 + 1520);
$t525 = F563::run($l12, $t524, $l31, $l24, $l43, $l32);
$l25 = $l34 + ($l35 + $t525);
goto B1832;
B1904:
if (((((F956::run($l11)) & 1) === 0))) { goto B1913; }
$l25 = $l35 + $l34;
goto B1832;
B1913:
F1693::run(($l6 + 4312) & 0xFFFFFFFF, $l1, $l2, $l3, $l15, 1);
$l25 = (namespace\__loadF64($l6 + 4312));
if ((($l25 < $l23))) { goto B1832; }
if ((($l23 != $l23))) { goto B1832; }
if ((($l25 == $l23))) { goto B1889; }
B1890:
$l25 = $l23;
goto B1832;
B1889:
$l25 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l23))[1]) | (\unpack('q', \pack('e', $l25))[1]))))[1];
goto B1832;
B1833:
F1693::run(($l6 + 4312) & 0xFFFFFFFF, $l1, $l2, $l3, $l15, 1);
$l23 = (namespace\__loadF64($l6 + 4320));
$l25 = (namespace\__loadF64($l6 + 4312));
B1832:
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
if ((($l14 === 0))) { goto B1744; }
if ((($l22 > $l25))) { goto B1742; }
if ((($l25 != $l25))) { goto B1742; }
if ((($l22 != $l25))) { goto B1743; }
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
goto B1742;
B1748:
$l25 = 0.0;
if (((($l14 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B1955; }
$l25 = (namespace\__loadF64($l20 + 2904)) * (namespace\__u64tof(((\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1)))));
B1955:
$l22 = ((namespace\__loadI328U($l20 + 3095))) ? $l22 : ($l26 + $l25);
$l27 = $l27 + $l25;
if (($l5 & 1)) { goto B1964; }
if (((namespace\__loadI328U((($l20 + 1488) & 0xFFFFFFFF))))) { goto B1964; }
if (((((int)(((namespace\__loadF64($l20 + 2952)) > (0.001)))) === 0))) { goto B1964; }
if ((((namespace\__loadI328U($l20 + 1512)) !== 1))) { goto B1964; }
$t548 = namespace\__loadF64($l20 + 1496);
$l27 = (F1745::run($l20, $t548, -1.0, ($l6 + 3944) & 0xFFFFFFFF, ($l6 + 3912) & 0xFFFFFFFF));
$l22 = $l27;
B1964:
namespace\__storeI64($l0 + 24, 0);
namespace\__storeI64($l0 + 32, 0);
namespace\__storeI3216($l0 + 40, 256);
$l22 = $l29 + ($l28 + $l22);
namespace\__storeF64($l0 + 16, $l22);
namespace\__storeF64($l0 + 8, $l29 + ($l28 + $l27));
namespace\__storeF64($l0, $l22);
goto B60;
B1747:
namespace\f48(1626380424, 860);
namespace\__trap();
B1746:
namespace\f45(1626380424, 928);
namespace\__trap();
B1745:
namespace\f48(1626380424, 965);
namespace\__trap();
B1744:
namespace\f45(1626380424, 1170);
namespace\__trap();
B1743:
$l22 = $l25;
B1742:
$l27 = $l27 + $l23;
$l26 = $l26 + $l25;
B1741:
$l3 = ($l4 + 8) & 0xFFFFFFFF;
continue 1;
}
B1707:
$l23 = $l22;
B1706:
$t550 = namespace\__loadF64($l6 + 4328);
$l27 = $l27 + $t550;
$l26 = $l26 + $l25;
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
continue 1;
}
B1626:
namespace\f45(1626380424, 763);
namespace\__trap();
B1625:
namespace\f45(1626380424, 736);
namespace\__trap();
B1624:
namespace\f48(1626380424, 701);
namespace\__trap();
B1623:
if ((($l12 !== 6))) { goto B2029; }
F1762::run(($l6 + 4312) & 0xFFFFFFFF, $l1, $l2, $l3, $l16, $l20, ($l6 + 3944) & 0xFFFFFFFF, ($l6 + 3912) & 0xFFFFFFFF, $l28, $l29, $l5, $l4);
$l27 = (namespace\__loadF64($l6 + 4320));
$l22 = (namespace\__loadF64($l6 + 4312));
namespace\__storeI64($l0 + 24, 0);
namespace\__storeF64($l0 + 16, $l22);
namespace\__storeF64($l0 + 8, $l27);
namespace\__storeF64($l0, $l22);
namespace\__storeI64($l0 + 32, 0);
namespace\__storeI3216($l0 + 40, 256);
goto B60;
B2029:
if (((($l15 & 30) !== 4))) { goto B2045; }
namespace\__storeI3216($l6 + 1142, 1);
$l27 = 0.0;
$l13 = 0;
$l22 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l16 = ((($l6 + 1142) & 0xFFFFFFFF) + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 3))) { goto B2056; }
$t556 = namespace\__loadI328U($l16);
F1760::run(($l6 + 4312) & 0xFFFFFFFF, $l1, $l2, $l3, $t556);
if ((((namespace\__loadI328U($l6 + 4312)) !== 1))) { goto B2063; }
$l26 = (namespace\__loadF64($l6 + 4320));
if ((($l22 > $l26))) { goto B2067; }
if ((($l26 != $l26))) { goto B2067; }
if ((($l22 == $l26))) { goto B2074; }
$l22 = $l26;
goto B2067;
B2074:
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l26))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
B2067:
$l26 = (namespace\__loadF64($l6 + 4328));
if ((($l27 > $l26))) { continue 2; }
if ((($l26 != $l26))) { continue 2; }
$l27 = (($l27 == $l26)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l26))[1]) & (\unpack('q', \pack('e', $l27))[1]))))[1]) : $l26;
continue 2;
B2063:
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l16 = ($l16 + 1) & 0xFFFFFFFF;
continue 1;
}
B2056:
break;
}
$l15 = ($l4 + 1) & 0xFFFFFFFF;
$l3 = ($l11 + 4) & 0xFFFFFFFF;
$l16 = ($l8 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = (namespace\__loadI32($l3));
if ((($l3 === 4294967295))) { goto B2106; }
$l8 = $l3;
if ((!(($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B2105; }
$l4 = ($l10 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t570 = ((namespace\__loadI328U($l4 + 26)) + 4294967295) & 0xFFFFFFFF;
if ($t570 === 0) { goto B2114; } elseif ($t570 === 1) { goto B2115; } else { goto B2103; }
B2115:
F526::run(($l6 + 168) & 0xFFFFFFFF, $l9, $l3);
$l8 = (namespace\__loadI64($l6 + 184));
namespace\__storeI64($l6 + 520, $l8);
namespace\__storeI64($l6 + 512, (namespace\__loadI64($l6 + 176)));
namespace\__storeI64($l6 + 504, (namespace\__loadI64($l6 + 168)));
$l11 = (F1566::run(($l6 + 504) & 0xFFFFFFFF));
if ((($l8 < 1))) { goto B2131; }
namespace\f64(($l6 + 504) & 0xFFFFFFFF);
B2131:
if (($l11 & 1)) { goto B2103; }
F1761::run(($l6 + 4312) & 0xFFFFFFFF, $l1, $l2, $l3);
$l26 = (namespace\__loadF64($l6 + 4312));
if ((($l22 > $l26))) { goto B2139; }
if ((($l26 != $l26))) { goto B2139; }
if ((($l22 == $l26))) { goto B2146; }
$l22 = $l26;
goto B2139;
B2146:
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l26))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
B2139:
$l26 = (namespace\__loadF64($l6 + 4320));
if ((($l27 > $l26))) { goto B2103; }
if ((($l26 != $l26))) { goto B2103; }
if ((($l27 == $l26))) { goto B2160; }
$l27 = $l26;
goto B2103;
B2160:
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l26))[1]) & (\unpack('q', \pack('e', $l27))[1]))))[1];
goto B2103;
B2114:
F906::run(($l6 + 144) & 0xFFFFFFFF, $l9, $l3);
$l13 = (namespace\__loadI64($l6 + 160));
namespace\__storeI64($l6 + 496, $l13);
namespace\__storeI64($l6 + 488, (namespace\__loadI64($l6 + 152)));
namespace\__storeI64($l6 + 480, (namespace\__loadI64($l6 + 144)));
$l11 = (F1351::run(($l6 + 480) & 0xFFFFFFFF));
if ((($l13 < 1))) { goto B2179; }
namespace\f64(($l6 + 480) & 0xFFFFFFFF);
B2179:
if (($l11 & 1)) { goto B2103; }
$l11 = 0;
if ((!(($l8 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B2187; }
$l11 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B2187:
if ((($l11 >= $l16))) { goto B2104; }
$l11 = ($l19 + ((($l11 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l11 + 3059)) === 20))) { goto B2103; }
if (((((namespace\__loadI328U($l11 + 3060)) & 6) === 2))) { goto B2103; }
F977::run(($l6 + 4312) & 0xFFFFFFFF, $l1, $l2, $l3, $l15);
$l26 = (namespace\__loadF64($l6 + 4312));
if ((($l22 > $l26))) { goto B2204; }
if ((($l26 != $l26))) { goto B2204; }
if ((($l22 == $l26))) { goto B2211; }
$l22 = $l26;
goto B2204;
B2211:
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l26))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
B2204:
$l26 = (namespace\__loadF64($l6 + 4320));
if ((($l27 > $l26))) { goto B2103; }
if ((($l26 != $l26))) { goto B2103; }
if ((($l27 == $l26))) { goto B2225; }
$l27 = $l26;
goto B2103;
B2225:
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l26))[1]) & (\unpack('q', \pack('e', $l27))[1]))))[1];
goto B2103;
B2106:
if (($l5 & 1)) { goto B2234; }
if (((namespace\__loadI328U((($l20 + 1488) & 0xFFFFFFFF))))) { goto B2234; }
if (((((int)(((namespace\__loadF64($l20 + 2952)) > (0.001)))) === 0))) { goto B2234; }
if ((((namespace\__loadI328U($l20 + 1512)) !== 1))) { goto B2234; }
$t614 = namespace\__loadF64($l20 + 1496);
$l27 = (F1745::run($l20, $t614, -1.0, ($l6 + 3944) & 0xFFFFFFFF, ($l6 + 3912) & 0xFFFFFFFF));
$l22 = $l27;
B2234:
namespace\__storeI64($l0 + 24, 0);
namespace\__storeI64($l0 + 32, 0);
namespace\__storeI3216($l0 + 40, 256);
$l22 = $l29 + ($l28 + $l22);
namespace\__storeF64($l0 + 16, $l22);
namespace\__storeF64($l0 + 8, $l29 + ($l28 + $l27));
namespace\__storeF64($l0, $l22);
goto B60;
B2105:
namespace\f48(1626380424, 1339);
namespace\__trap();
B2104:
namespace\f48(1626380424, 1433);
namespace\__trap();
B2103:
$l3 = ($l4 + 8) & 0xFFFFFFFF;
continue 1;
}
B2045:
namespace\__fill($__bloodpdfEngineM, ($l6 + 1088) & 0xFFFFFFFF, 0, 48);
namespace\__storeI64($l6 + 1080, 0);
$l12 = 1;
namespace\__storeI328($l6 + 1128, 1);
namespace\__storeI328($l6 + 1079, 0);
namespace\__storeI64($l6 + 1064, 0);
$l22 = 0.0;
$l16 = (int)(($l15 === 2));
if (($l16)) { goto B2277; }
$l22 = (namespace\__loadF64($l20 + 2864));
B2277:
$l21 = (namespace\__loadI328U($l20 + 3145));
namespace\__storeF64($l6 + 1056, ($l21) ? (0.0) : $l22);
$l18 = (namespace\__loadI328U($l20 + 3146));
F1763::run(($l6 + 1008) & 0xFFFFFFFF, $l1, $l2, $l3, 1);
F1764::run($l16, 0, ($l6 + 1088) & 0xFFFFFFFF, ($l6 + 1080) & 0xFFFFFFFF, ($l6 + 1079) & 0xFFFFFFFF, ($l6 + 1064) & 0xFFFFFFFF, ($l6 + 1056) & 0xFFFFFFFF, ($l6 + 1008) & 0xFFFFFFFF);
$l21 = (int)(($l18 === $l21));
$l16 = (namespace\__loadI328U($l20 + 3079));
if ((($l16 > 5))) { goto B2293; }
$l44 = 1;
if ((((1 << ($l16 & 31)) & 0xFFFFFFFF) & 44)) { goto B2292; }
B2293:
$l44 = (int)(($l16 === 4));
$l12 = 0;
B2292:
$l32 = ($l21) ? (0.0) : $l22;
$l45 = ($l4 + 1) & 0xFFFFFFFF;
$l4 = ($l11 + 4) & 0xFFFFFFFF;
$l18 = ($l8 & 0xFFFFFFFF);
$l46 = ($l6 + 1129) & 0xFFFFFFFF;
$l47 = ($l20 + 1984) & 0xFFFFFFFF;
$l21 = 0;
$l27 = 0.0;
$l31 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = (namespace\__loadI32($l4));
if ((($l4 === 4294967295))) { goto B2332; }
$l8 = $l4;
if ((!(($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B2331; }
$l16 = ($l10 + ((($l4 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t627 = ((namespace\__loadI328U($l16 + 26)) + 4294967295) & 0xFFFFFFFF;
if ($t627 === 0) { goto B2340; } elseif ($t627 === 1) { goto B2341; } else { goto B2316; }
B2341:
F526::run(($l6 + 264) & 0xFFFFFFFF, $l9, $l4);
$l13 = (namespace\__loadI64($l6 + 280));
namespace\__storeI64($l6 + 1000, $l13);
$l30 = (namespace\__loadI64($l6 + 272));
namespace\__storeI64($l6 + 992, $l30);
namespace\__storeI64($l6 + 984, (namespace\__loadI64($l6 + 264)));
$l8 = 0;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l30 = (($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $l30;
if (((($l30 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B2363; }
$l13 = $l30;
if ((($l44 === 0))) { goto B2368; }
$l13 = (F1765::run(($l6 + 984) & 0xFFFFFFFF, $l14, 10));
B2368:
if ((($l8 !== 0))) { goto B2374; }
if ((($l13 === $l30))) { goto B2361; }
B2374:
if (((($l13 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B2380; }
if ((!(($l30 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B2362; }
B2380:
namespace\f48(1626380424, 1690);
namespace\__trap();
B2363:
if ((($l13 < 1))) { goto B2316; }
namespace\f64(($l6 + 984) & 0xFFFFFFFF);
goto B2316;
B2362:
namespace\f574(($l6 + 240) & 0xFFFFFFFF, ($l6 + 984) & 0xFFFFFFFF, $l14, $l13, 0, 3252760849);
$l30 = (namespace\__loadI64($l6 + 240));
namespace\__storeI64($l6 + 960, $l30);
$l14 = (namespace\__loadI64($l6 + 256));
namespace\__storeI64($l6 + 976, $l14);
$l36 = (namespace\__loadI64($l6 + 248));
namespace\__storeI64($l6 + 968, $l36);
namespace\__storeI64($l6 + 664, $l14);
namespace\__storeI64($l6 + 648, $l30);
namespace\__storeI64($l6 + 656, $l36);
if ((($l14 > 0))) { goto B2408; }
if ((($l14 !== -5764607523034234880))) { goto B2407; }
B2408:
namespace\f115(($l6 + 648) & 0xFFFFFFFF);
B2407:
if ((($l14 < 1))) { goto B2360; }
namespace\f64(($l6 + 960) & 0xFFFFFFFF);
goto B2360;
B2361:
$l14 = (namespace\__loadI64($l6 + 1000));
namespace\__storeI64($l6 + 664, $l14);
namespace\__storeI64($l6 + 656, (namespace\__loadI64($l6 + 992)));
namespace\__storeI64($l6 + 648, (namespace\__loadI64($l6 + 984)));
if ((($l14 > 0))) { goto B2428; }
if ((($l14 !== -5764607523034234880))) { goto B2360; }
B2428:
namespace\f115(($l6 + 648) & 0xFFFFFFFF);
B2360:
namespace\__storeI64($l6 + 952, (namespace\__loadI64($l6 + 664)));
namespace\__storeI64($l6 + 944, (namespace\__loadI64($l6 + 656)));
namespace\__storeI64($l6 + 936, (namespace\__loadI64($l6 + 648)));
$l14 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
if ((($l14 === 0))) { goto B2330; }
if ((($l8 === 0))) { goto B2445; }
$l22 = (namespace\__loadF64($l6 + 1088));
if ((($l31 > $l22))) { goto B2448; }
if ((($l22 != $l22))) { goto B2448; }
if ((($l31 == $l22))) { goto B2455; }
$l31 = $l22;
goto B2448;
B2455:
$l31 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l31))[1]))))[1];
B2448:
$l22 = (namespace\__loadF64($l6 + 1080));
if ((($l27 > $l22))) { goto B2463; }
if ((($l22 != $l22))) { goto B2463; }
if ((($l27 == $l22))) { goto B2470; }
$l27 = $l22;
goto B2463;
B2470:
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l27))[1]))))[1];
B2463:
if ((($l15 !== 2))) { goto B2479; }
namespace\__storeI64($l6 + 1112, 0);
$l21 = 1;
$l4 = 0;
goto B2478;
B2479:
namespace\__fill($__bloodpdfEngineM, ($l6 + 1088) & 0xFFFFFFFF, 0, 40);
namespace\__storeI32($l46 + 3, 0);
namespace\__storeI32($l46, 0);
$l4 = 1;
B2478:
namespace\__storeI64($l6 + 1080, 0);
namespace\__storeI328($l6 + 1128, $l4);
namespace\__storeI328($l6 + 1079, 0);
namespace\__storeI64($l6 + 1064, 0);
namespace\__storeF64($l6 + 1056, $l32);
B2445:
if ((($l8 === -1))) { goto B2329; }
if (($l12)) { goto B2505; }
$l4 = (namespace\__loadI328U($l6 + 1079));
if (((((F1566::run(($l6 + 936) & 0xFFFFFFFF)) & 1) === 0))) { goto B2510; }
$l4 = $l4 & 1;
if (($l4)) { goto B2516; }
if ((($l15 !== 2))) { goto B2515; }
$l13 = (namespace\__loadI64($l6 + 952));
$t672 = namespace\__loadI64($l6 + 944);
$l30 = (($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $t672;
if ((($l13 < 1))) { goto B2526; }
namespace\f64(($l6 + 936) & 0xFFFFFFFF);
B2526:
if ((($l30 === 0))) { goto B2514; }
namespace\__storeI328($l6 + 1129, 1);
goto B2514;
B2516:
if ((((namespace\__loadI64($l6 + 952)) < 1))) { goto B2514; }
namespace\f64(($l6 + 936) & 0xFFFFFFFF);
goto B2514;
B2515:
if ((((namespace\__loadI64($l6 + 952)) < 1))) { goto B2514; }
namespace\f64(($l6 + 936) & 0xFFFFFFFF);
B2514:
namespace\__storeI328($l6 + 1128, 0);
namespace\__storeI64($l6 + 1112, 0);
if ((($l4 === 0))) { goto B2500; }
if ((((namespace\__loadF64($l6 + 1064)) == (0.0)))) { goto B2501; }
goto B2500;
B2510:
if (((($l4 & 1) === 0))) { goto B2504; }
B2505:
$l13 = (namespace\__loadI64($l6 + 664));
namespace\__storeI64($l6 + 640, $l13);
namespace\__storeI64($l6 + 632, (namespace\__loadI64($l6 + 656)));
namespace\__storeI64($l6 + 624, (namespace\__loadI64($l6 + 648)));
if ((($l13 > 0))) { goto B2567; }
if ((($l13 !== -5764607523034234880))) { goto B2566; }
B2567:
namespace\f115(($l6 + 624) & 0xFFFFFFFF);
B2566:
namespace\__storeI64($l6 + 928, (namespace\__loadI64($l6 + 640)));
namespace\__storeI64($l6 + 920, (namespace\__loadI64($l6 + 632)));
namespace\__storeI64($l6 + 912, (namespace\__loadI64($l6 + 624)));
if ((($l12 === 0))) { goto B2503; }
$l13 = (namespace\__loadI64($l6 + 640));
namespace\__storeI64($l6 + 616, $l13);
namespace\__storeI64($l6 + 608, (namespace\__loadI64($l6 + 632)));
namespace\__storeI64($l6 + 600, (namespace\__loadI64($l6 + 624)));
if ((($l13 > 0))) { goto B2591; }
if ((($l13 !== -5764607523034234880))) { goto B2590; }
B2591:
namespace\f115(($l6 + 600) & 0xFFFFFFFF);
B2590:
namespace\__storeI64($l6 + 904, (namespace\__loadI64($l6 + 616)));
namespace\__storeI64($l6 + 896, (namespace\__loadI64($l6 + 608)));
namespace\__storeI64($l6 + 888, (namespace\__loadI64($l6 + 600)));
$l4 = 0;
goto B2502;
B2504:
$l13 = (namespace\__loadI64($l6 + 952));
$t701 = namespace\__loadI64($l6 + 944);
$l4 = (int)(($l13 < -6917529027641081856));
$l30 = ($l4) ? (((($l13 >> 56) & 255)) & 31) : $t701;
$l13 = (F1766::run(($l6 + 936) & 0xFFFFFFFF));
if (((($l30 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B2328; }
$t704 = namespace\__loadI32($l6 + 936);
F710::run(($l6 + 216) & 0xFFFFFFFF, ((($l4) ? (($l6 + 936) & 0xFFFFFFFF) : $t704) + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l30 - $l13) ? $v64 : namespace\__sub64($l30, $l13)), 2863797501);
$l13 = (namespace\__loadI64($l6 + 216));
namespace\__storeI64($l6 + 624, $l13);
$l30 = (namespace\__loadI64($l6 + 232));
namespace\__storeI64($l6 + 640, $l30);
$l36 = (namespace\__loadI64($l6 + 224));
namespace\__storeI64($l6 + 632, $l36);
namespace\__storeI64($l6 + 912, $l13);
namespace\__storeI64($l6 + 920, $l36);
namespace\__storeI64($l6 + 928, $l30);
B2503:
$l13 = (namespace\__loadI64($l6 + 928));
$l30 = (namespace\__loadI64($l6 + 920));
$l4 = (namespace\__loadI32($l6 + 912));
$l36 = (F1767::run(($l6 + 912) & 0xFFFFFFFF, 0));
$l11 = (int)(($l13 < -6917529027641081856));
if ((namespace\__ltu64((($l11) ? (((($l13 >> 56) & 255)) & 31) : $l30), $l36))) { goto B2327; }
F710::run(($l6 + 192) & 0xFFFFFFFF, ($l11) ? (($l6 + 912) & 0xFFFFFFFF) : $l4, $l36, 1774442475);
$l36 = (namespace\__loadI64($l6 + 192));
namespace\__storeI64($l6 + 600, $l36);
$l13 = (namespace\__loadI64($l6 + 208));
namespace\__storeI64($l6 + 616, $l13);
$l30 = (namespace\__loadI64($l6 + 200));
namespace\__storeI64($l6 + 608, $l30);
namespace\__storeI64($l6 + 904, $l13);
namespace\__storeI64($l6 + 896, $l30);
namespace\__storeI64($l6 + 888, $l36);
$t716 = namespace\__loadI64($l6 + 928);
$t717 = (($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $l30;
$l13 = $t716;
$t718 = namespace\__loadI64($l6 + 920);
$l4 = (int)(namespace\__ltu64($t717, ((($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $t718)));
B2502:
F1617::run(($l6 + 4312) & 0xFFFFFFFF, $l2, ($l6 + 888) & 0xFFFFFFFF, $l20);
if ((((namespace\__loadI64($l6 + 904)) < 1))) { goto B2663; }
namespace\f64(($l6 + 888) & 0xFFFFFFFF);
B2663:
namespace\__copy($__bloodpdfEngineM, ($l6 + 840) & 0xFFFFFFFF, ($l6 + 4312) & 0xFFFFFFFF, 48);
if ((($l15 !== 2))) { goto B2671; }
$l13 = (namespace\__loadI64($l6 + 928));
$l11 = (int)(($l13 < -6917529027641081856));
$l30 = ((($l13 >> 56) & 255)) & 31;
$l36 = (namespace\__loadI64($l6 + 920));
if ((($l13 < 1))) { goto B2680; }
namespace\f64(($l6 + 912) & 0xFFFFFFFF);
B2680:
$l30 = ($l11) ? $l30 : $l36;
$l13 = (namespace\__loadI64($l6 + 952));
$t726 = namespace\__loadI64($l6 + 944);
$l36 = (($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $t726;
if ((($l13 < 1))) { goto B2690; }
namespace\f64(($l6 + 936) & 0xFFFFFFFF);
B2690:
if ((!(($l30 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B2670; }
namespace\__storeI3216($l6 + 880, 256);
goto B2670;
B2671:
if ((((namespace\__loadI64($l6 + 928)) < 1))) { goto B2700; }
namespace\f64(($l6 + 912) & 0xFFFFFFFF);
B2700:
if ((((namespace\__loadI64($l6 + 952)) < 1))) { goto B2670; }
namespace\f64(($l6 + 936) & 0xFFFFFFFF);
B2670:
if ((($l4 === 0))) { goto B2711; }
namespace\__storeI328($l6 + 880, 0);
namespace\__storeI64($l6 + 864, 0);
B2711:
F1764::run((int)(($l15 === 2)), $l21, ($l6 + 1088) & 0xFFFFFFFF, ($l6 + 1080) & 0xFFFFFFFF, ($l6 + 1079) & 0xFFFFFFFF, ($l6 + 1064) & 0xFFFFFFFF, ($l6 + 1056) & 0xFFFFFFFF, ($l6 + 840) & 0xFFFFFFFF);
$t734 = namespace\__loadI328U($l6 + 1079);
if (((($l4 & $t734) === 0))) { goto B2500; }
B2501:
$t736 = namespace\__loadI32($l20 + 1976);
$t737 = namespace\__loadI64($l47);
$t738 = namespace\__loadI3216U($l20 + 3036);
$t739 = namespace\__loadI328U($l20 + 3073);
$t740 = F1239::run($l2, $t736, $t737, $t738, $t739, 100.0);
$t741 = namespace\__loadF64($l20 + 2832);
$t742 = namespace\__loadF64($l20 + 2848);
$t743 = namespace\__loadI328U($l20 + 3126);
$t744 = namespace\__loadI328U($l20 + 3127);
$t745 = F1250::run($l2, $t740, 1245176, $t741, $t742, $t743, $t744);
$t746 = namespace\__loadF64($l20 + 2856);
namespace\__storeF64($l6 + 1064, $t745 + $t746);
B2500:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l30 = (namespace\__loadI64($l6 + 992));
$l13 = (namespace\__loadI64($l6 + 1000));
continue 1;
}
B2340:
$l11 = 0;
if ((!(($l8 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B2744; }
$l11 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B2744:
if ((($l11 >= $l18))) { goto B2326; }
$l11 = ($l19 + ((($l11 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l48 = (namespace\__loadI328U($l11 + 3059));
if ((($l48 === 20))) { goto B2316; }
if (((((namespace\__loadI328U($l11 + 3060)) & 6) === 2))) { goto B2316; }
F906::run(($l6 + 288) & 0xFFFFFFFF, $l9, $l4);
$l8 = (namespace\__loadI64($l6 + 304));
namespace\__storeI64($l6 + 832, $l8);
$l13 = (namespace\__loadI64($l6 + 296));
namespace\__storeI64($l6 + 824, $l13);
namespace\__storeI32($l6 + 820, (namespace\__loadI32($l6 + 292)));
$l11 = (namespace\__loadI32($l6 + 288));
namespace\__storeI32($l6 + 816, $l11);
$l49 = (int)(($l8 < -6917529027641081856));
if ((((($l49) ? (((($l8 >> 56) & 255)) & 31) : $l13) !== 2))) { goto B2773; }
if (((namespace\f21(($l49) ? (($l6 + 816) & 0xFFFFFFFF) : $l11, 1054290, 2)))) { goto B2773; }
if ((($l8 < 1))) { goto B2780; }
namespace\f64(($l6 + 816) & 0xFFFFFFFF);
B2780:
$l22 = (namespace\__loadF64($l6 + 1088));
if ((($l31 > $l22))) { goto B2785; }
if ((($l22 != $l22))) { goto B2785; }
if ((($l31 == $l22))) { goto B2792; }
$l31 = $l22;
goto B2785;
B2792:
$l31 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l31))[1]))))[1];
B2785:
$l22 = (namespace\__loadF64($l6 + 1080));
if ((($l27 > $l22))) { goto B2800; }
if ((($l22 != $l22))) { goto B2800; }
if ((($l27 == $l22))) { goto B2807; }
$l27 = $l22;
goto B2800;
B2807:
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l27))[1]))))[1];
B2800:
if ((($l15 !== 2))) { goto B2816; }
namespace\__storeI64($l6 + 1112, 0);
$l21 = 1;
$l4 = 0;
goto B2815;
B2816:
namespace\__fill($__bloodpdfEngineM, ($l6 + 1088) & 0xFFFFFFFF, 0, 40);
namespace\__storeI32($l46 + 3, 0);
namespace\__storeI32($l46, 0);
$l4 = 1;
B2815:
namespace\__storeI64($l6 + 1080, 0);
namespace\__storeI328($l6 + 1128, $l4);
namespace\__storeI328($l6 + 1079, 0);
namespace\__storeI64($l6 + 1064, 0);
namespace\__storeF64($l6 + 1056, $l32);
goto B2316;
B2773:
if (((F1269::run($l48)) & 1)) { goto B2318; }
$l11 = (F1232::run(($l6 + 816) & 0xFFFFFFFF, 0));
if ((($l8 < 1))) { goto B2841; }
namespace\f64(($l6 + 816) & 0xFFFFFFFF);
B2841:
if (($l11 & 1)) { goto B2317; }
$l22 = (namespace\__loadF64($l6 + 1088));
if ((($l31 > $l22))) { goto B2320; }
if ((($l22 != $l22))) { goto B2320; }
if ((($l31 != $l22))) { goto B2319; }
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l31))[1]))))[1];
goto B2319;
B2332:
F1763::run(($l6 + 672) & 0xFFFFFFFF, $l1, $l2, $l3, 0);
F1764::run((int)(($l15 === 2)), $l21, ($l6 + 1088) & 0xFFFFFFFF, ($l6 + 1080) & 0xFFFFFFFF, ($l6 + 1079) & 0xFFFFFFFF, ($l6 + 1064) & 0xFFFFFFFF, ($l6 + 1056) & 0xFFFFFFFF, ($l6 + 672) & 0xFFFFFFFF);
$l22 = (namespace\__loadF64($l6 + 1088));
if ((($l31 > $l22))) { goto B2861; }
if ((($l22 != $l22))) { goto B2861; }
if ((($l31 == $l22))) { goto B2868; }
$l31 = $l22;
goto B2861;
B2868:
$l31 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l31))[1]))))[1];
B2861:
$l32 = 0.0;
if (((((int)(($l31 >= (0.0)))) === 0))) { goto B2877; }
$l32 = $l31;
if ((($l31 != (0.0)))) { goto B2877; }
$l32 = 0.0;
B2877:
$l22 = (namespace\__loadF64($l6 + 1080));
if ((($l27 > $l22))) { goto B2885; }
if ((($l22 != $l22))) { goto B2885; }
if ((($l27 == $l22))) { goto B2892; }
$l27 = $l22;
goto B2885;
B2892:
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l27))[1]))))[1];
B2885:
$l22 = 0.0;
if (((((int)(($l27 >= (0.0)))) === 0))) { goto B2901; }
$l22 = $l27;
if ((($l27 != (0.0)))) { goto B2901; }
$l22 = 0.0;
B2901:
if (($l5 & 1)) { goto B2321; }
if (((namespace\__loadI328U((($l20 + 1488) & 0xFFFFFFFF))))) { goto B2323; }
if (((((int)(((namespace\__loadF64($l20 + 2952)) > (0.001)))) === 0))) { goto B2323; }
if ((((namespace\__loadI328U($l20 + 1512)) !== 1))) { goto B2323; }
$t802 = namespace\__loadF64($l20 + 1496);
$l27 = (F1745::run($l20, $t802, -1.0, ($l6 + 3944) & 0xFFFFFFFF, ($l6 + 3912) & 0xFFFFFFFF));
if ((($l32 > $l27))) { goto B2325; }
if ((($l27 != $l27))) { goto B2325; }
$l31 = $l27;
if ((($l32 != $l27))) { goto B2324; }
$l31 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l27))[1]) & (\unpack('q', \pack('e', $l32))[1]))))[1];
goto B2324;
B2331:
namespace\f48(1626380424, 1642);
namespace\__trap();
B2330:
namespace\f45(1626380424, 1697);
namespace\__trap();
B2329:
namespace\f45(1626380424, 1751);
namespace\__trap();
B2328:
namespace\f48(1431898750, 3);
namespace\__trap();
B2327:
namespace\f48(887221237, 3);
namespace\__trap();
B2326:
namespace\f48(1626380424, 1934);
namespace\__trap();
B2325:
$l31 = $l32;
B2324:
if ((($l22 > $l27))) { goto B2322; }
if ((($l27 != $l27))) { goto B2322; }
if ((($l22 == $l27))) { goto B2957; }
$l22 = $l27;
goto B2322;
B2957:
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l27))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
goto B2322;
B2323:
$l31 = $l32;
B2322:
if ((((namespace\__loadI328U($l20 + 1536)) === 1))) { goto B2969; }
$l26 = $l31;
goto B2968;
B2969:
$t812 = namespace\__loadI328U((($l20 + 3061) & 0xFFFFFFFF));
$t813 = namespace\__loadF64($l20 + 1520);
$l27 = (F563::run($t812, $t813, $l24, $l23, $l25, $l26));
if ((($l31 > $l27))) { goto B2977; }
if ((($l27 != $l27))) { goto B2977; }
$l26 = $l27;
if ((($l31 != $l27))) { goto B2976; }
$l26 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l27))[1]) & (\unpack('q', \pack('e', $l31))[1]))))[1];
goto B2976;
B2977:
$l26 = $l31;
B2976:
if ((($l22 > $l27))) { goto B2968; }
if ((($l27 != $l27))) { goto B2968; }
if ((($l22 == $l27))) { goto B2998; }
$l22 = $l27;
goto B2968;
B2998:
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l27))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
B2968:
if ((((namespace\__loadI328U($l20 + 1560)) === 1))) { goto B3006; }
$l32 = $l26;
goto B2321;
B3006:
$t823 = namespace\__loadI328U((($l20 + 3061) & 0xFFFFFFFF));
$t824 = namespace\__loadF64($l20 + 1544);
$t825 = namespace\__loadF64($l6 + 3952);
$t826 = namespace\__loadF64($l6 + 3968);
$t827 = namespace\__loadF64($l6 + 3920);
$t828 = namespace\__loadF64($l6 + 3936);
$l27 = (F563::run($t823, $t824, $t825, $t826, $t827, $t828));
if ((($l26 < $l27))) { goto B3014; }
if ((($l27 != $l27))) { goto B3014; }
$l32 = $l27;
if ((($l26 != $l27))) { goto B3013; }
$l32 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l27))[1]) | (\unpack('q', \pack('e', $l26))[1]))))[1];
goto B3013;
B3014:
$l32 = $l26;
B3013:
if ((($l22 < $l27))) { goto B2321; }
if ((($l27 != $l27))) { goto B2321; }
if ((($l22 == $l27))) { goto B3039; }
$l22 = $l27;
goto B2321;
B3039:
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l27))[1]) | (\unpack('q', \pack('e', $l22))[1]))))[1];
B2321:
if ((($l15 !== 2))) { goto B3047; }
$t837 = namespace\__loadF64($l6 + 3968);
$t838 = namespace\__loadF64($l6 + 3936);
$l25 = $t837 + $t838;
$l26 = 0.0;
$l27 = 0.0;
$l23 = (namespace\__loadF64($l6 + 3904));
if (((((int)(($l23 >= (0.0)))) === 0))) { goto B3055; }
$l27 = $l23;
if ((($l23 != (0.0)))) { goto B3055; }
$l27 = 0.0;
B3055:
$t842 = namespace\__loadF64($l6 + 3952);
$t843 = namespace\__loadF64($l6 + 3920);
$l23 = $t842 + $t843;
$l27 = $l25 + $l27;
$l25 = (namespace\__loadF64($l6 + 3888));
if (((((int)(($l25 >= (0.0)))) === 0))) { goto B3069; }
$l26 = $l25;
if ((($l25 != (0.0)))) { goto B3069; }
$l26 = 0.0;
B3069:
namespace\__storeF64($l6 + 1096, $l29 + ($l28 + $l22));
namespace\__storeF64($l6 + 1088, $l29 + ($l28 + $l32));
$t847 = namespace\__loadF64($l6 + 1104);
$l22 = $l23 + $l26;
$l3 = (namespace\__loadI328U($l6 + 1128));
namespace\__storeF64($l6 + 1104, ($l27 + $t847) + (($l3) ? $l22 : (0.0)));
$t849 = namespace\__loadF64($l6 + 1112);
$l22 = (($l3) ? $l27 : (0.0)) + ($l22 + $t849);
namespace\__storeF64($l6 + 1112, $l22);
if (($l3)) { goto B3089; }
$l27 = (namespace\__loadF64($l6 + 1120));
if ((($l27 > $l22))) { goto B3092; }
if ((($l22 != $l22))) { goto B3092; }
if ((($l27 == $l22))) { goto B3099; }
$l27 = $l22;
goto B3092;
B3099:
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l27))[1]))))[1];
B3092:
namespace\__storeF64($l6 + 1120, $l27);
B3089:
namespace\__copy($__bloodpdfEngineM, $l0, ($l6 + 1088) & 0xFFFFFFFF, 48);
goto B60;
B3047:
namespace\__storeI64($l0 + 24, 0);
namespace\__storeI64($l0 + 32, 0);
namespace\__storeI3216($l0 + 40, 256);
$l27 = $l29 + ($l28 + $l32);
namespace\__storeF64($l0 + 16, $l27);
namespace\__storeF64($l0 + 8, $l29 + ($l28 + $l22));
namespace\__storeF64($l0, $l27);
goto B60;
B2320:
$l22 = $l31;
B2319:
$l31 = (namespace\__loadF64($l6 + 1080));
if ((($l27 > $l31))) { goto B3123; }
if ((($l31 != $l31))) { goto B3123; }
if ((($l27 == $l31))) { goto B3130; }
$l27 = $l31;
goto B3123;
B3130:
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l31))[1]) & (\unpack('q', \pack('e', $l27))[1]))))[1];
B3123:
$l11 = (int)(($l15 !== 2));
if (($l11)) { goto B3139; }
namespace\__storeI64($l6 + 1112, 0);
$l21 = 1;
$l48 = 0;
goto B3138;
B3139:
namespace\__fill($__bloodpdfEngineM, ($l6 + 1088) & 0xFFFFFFFF, 0, 40);
namespace\__storeI32($l46 + 3, 0);
namespace\__storeI32($l46, 0);
$l48 = 1;
B3138:
namespace\__storeI64($l6 + 1080, 0);
namespace\__storeI328($l6 + 1128, $l48);
namespace\__storeI328($l6 + 1079, 0);
namespace\__storeI64($l6 + 1064, 0);
namespace\__storeI64($l6 + 1056, 0);
F977::run(($l6 + 720) & 0xFFFFFFFF, $l1, $l2, $l4, $l45);
$l43 = (namespace\__loadF64($l6 + 720));
if ((($l22 > $l43))) { goto B3160; }
if ((($l43 != $l43))) { goto B3160; }
$l31 = $l43;
if ((($l22 != $l43))) { goto B3159; }
$l31 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l43))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
goto B3159;
B3160:
$l31 = $l22;
B3159:
$l22 = (namespace\__loadF64($l6 + 728));
if ((($l27 > $l22))) { goto B3175; }
if ((($l22 != $l22))) { goto B3175; }
if ((($l27 == $l22))) { goto B3182; }
$l27 = $l22;
goto B3175;
B3182:
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l27))[1]))))[1];
B3175:
if (($l11)) { goto B2316; }
$l22 = (namespace\__loadF64($l6 + 1120));
if ((($l22 > $l43))) { goto B3192; }
if ((($l43 != $l43))) { goto B3192; }
if ((($l22 == $l43))) { goto B3199; }
$l22 = $l43;
goto B3192;
B3199:
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l43))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
B3192:
namespace\__storeF64($l6 + 1120, $l22);
goto B2316;
B2318:
if ((($l8 < 1))) { goto B2317; }
namespace\f64(($l6 + 816) & 0xFFFFFFFF);
B2317:
F977::run(($l6 + 768) & 0xFFFFFFFF, $l1, $l2, $l4, $l45);
F1764::run((int)(($l15 === 2)), $l21, ($l6 + 1088) & 0xFFFFFFFF, ($l6 + 1080) & 0xFFFFFFFF, ($l6 + 1079) & 0xFFFFFFFF, ($l6 + 1064) & 0xFFFFFFFF, ($l6 + 1056) & 0xFFFFFFFF, ($l6 + 768) & 0xFFFFFFFF);
B2316:
$l4 = ($l16 + 8) & 0xFFFFFFFF;
continue 1;
}
B1448:
$l7 = (namespace\__loadI64($l6 + 472));
$l8 = (namespace\__loadI64($l6 + 464));
$l1 = (namespace\__loadI32($l6 + 460));
$l5 = (namespace\__loadI32($l6 + 456));
B1447:
namespace\__storeI64($l6 + 584, $l8);
namespace\__storeI32($l6 + 580, $l1);
namespace\__storeI32($l6 + 576, $l5);
namespace\__storeI64($l6 + 592, $l7);
F284::run(($l6 + 72) & 0xFFFFFFFF, ($l6 + 576) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l6 + 88));
$l13 = (namespace\__loadI64($l6 + 80));
$l5 = (namespace\__loadI32($l6 + 76));
$l1 = (namespace\__loadI32($l6 + 72));
if ((($l7 < 1))) { goto B3243; }
namespace\f64(($l6 + 576) & 0xFFFFFFFF);
B3243:
namespace\__storeI64($l6 + 1336, $l8);
namespace\__storeI64($l6 + 1328, $l13);
namespace\__storeI32($l6 + 1324, $l5);
namespace\__storeI32($l6 + 1320, $l1);
$t884 = (namespace\f63(1222256, ($l6 + 1320) & 0xFFFFFFFF));
if ($t884 === 0) { goto B3258; } elseif ($t884 === 1) { goto B3257; } elseif ($t884 === 2) { goto B3256; } elseif ($t884 === 3) { goto B3255; } elseif ($t884 === 4) { goto B3259; } elseif ($t884 === 5) { goto B3259; } elseif ($t884 === 6) { goto B3259; } else { goto B3254; }
B3259:
$l5 = 0;
$l7 = namespace\__add64(((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l13), -5);
if ((((1 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B3253; }
$t886 = ($l7 & 0xFFFFFFFF);
if ($t886 === 0) { goto B3269; } elseif ($t886 === 1) { goto B3268; } else { goto B3269; }
B3269:
$l5 = (int)(((namespace\f21((($l8 < -6917529027641081856)) ? (($l6 + 1320) & 0xFFFFFFFF) : $l1, 1052143, 5)) === 0));
goto B3253;
B3268:
if (((namespace\f21((($l8 < -6917529027641081856)) ? (($l6 + 1320) & 0xFFFFFFFF) : $l1, 1051708, 6)))) { goto B3253; }
$l1 = 1051715;
$l7 = 6;
if ((($l8 < 1))) { goto B3252; }
namespace\f64(($l6 + 1320) & 0xFFFFFFFF);
goto B3252;
B3258:
$l22 = 0.0;
if ((($l8 < 1))) { goto B1446; }
namespace\f64(($l6 + 1320) & 0xFFFFFFFF);
goto B1446;
B3257:
$l22 = 10.0;
if ((($l8 < 1))) { goto B1446; }
namespace\f64(($l6 + 1320) & 0xFFFFFFFF);
goto B1446;
B3256:
$l22 = 10.0;
if ((($l8 < 1))) { goto B1446; }
namespace\f64(($l6 + 1320) & 0xFFFFFFFF);
goto B1446;
B3255:
$l22 = 24.0;
if ((($l8 < 1))) { goto B1446; }
namespace\f64(($l6 + 1320) & 0xFFFFFFFF);
goto B1446;
B3254:
if ((($l8 < 1))) { goto B3311; }
namespace\f64(($l6 + 1320) & 0xFFFFFFFF);
B3311:
$t896 = F1363::run($l9, $l3, 1245032, 20);
$t897 = namespace\__loadF64($l20 + 2848);
$t898 = namespace\__loadI328U($l20 + 3126);
$t899 = namespace\__loadI328U($l20 + 3127);
$l22 = (F1250::run($l2, $l4, 1222232, $l27, $t897, $t898, $t899));
$l22 = (((float)$t896) + (1.0)) * ((($l22 > (1.0))) ? $l22 : ($l27 * (0.56)));
goto B1446;
B3253:
if ((($l8 < 1))) { goto B3325; }
namespace\f64(($l6 + 1320) & 0xFFFFFFFF);
B3325:
$l1 = ($l5) ? 1052149 : 1054764;
$l7 = ($l5) ? 5 : 6;
B3252:
F285::run(($l6 + 416) & 0xFFFFFFFF, $l9, $l3, 1239848);
if (((namespace\__loadI328U($l6 + 416)))) { goto B3335; }
$l3 = 0;
$l8 = 0;
goto B3334;
B3335:
$l8 = (namespace\__loadI64($l6 + 440));
$l7 = (namespace\__loadI64($l6 + 432));
$l3 = (namespace\__loadI32($l6 + 428));
$l1 = (namespace\__loadI32($l6 + 424));
B3334:
namespace\__storeI64($l6 + 1304, $l7);
namespace\__storeI32($l6 + 1300, $l3);
namespace\__storeI32($l6 + 1296, $l1);
namespace\__storeI64($l6 + 1312, $l8);
$t908 = namespace\__loadF64($l20 + 2848);
$t909 = namespace\__loadI328U($l20 + 3126);
$t910 = namespace\__loadI328U($l20 + 3127);
$l22 = (F1250::run($l2, $l4, ($l6 + 1296) & 0xFFFFFFFF, $l27, $t908, $t909, $t910));
if ((($l8 < 1))) { goto B3361; }
namespace\f64(($l6 + 1296) & 0xFFFFFFFF);
B3361:
$l22 = $l22 + (16.0);
B1446:
namespace\__storeI64($l0 + 24, 0);
namespace\__storeI64($l0 + 32, 0);
namespace\__storeI3216($l0 + 40, 256);
$l22 = $l29 + ($l28 + $l22);
namespace\__storeF64($l0 + 16, $l22);
namespace\__storeF64($l0 + 8, $l22);
namespace\__storeF64($l0, $l22);
goto B60;
B69:
$l3 = 0;
$t913 = namespace\__loadI64($l1 + 2432);
$l8 = (($l8 >> 32) & 4294967295);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t913 ^ \PHP_INT_MIN)))) { goto B3378; }
$l3 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B3378:
$t917 = namespace\__loadI64($l1 + 736);
if (((($l3 ^ \PHP_INT_MIN) < ($t917 ^ \PHP_INT_MIN)))) { goto B3387; }
namespace\f48(1285996029, 18);
namespace\__trap();
B3387:
$t919 = namespace\__loadI32($l1 + 728);
F1617::run($l0, $l2, ($l6 + 4312) & 0xFFFFFFFF, ($t919 + ((($l3 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l6 + 4328)) < 1))) { goto B60; }
B68:
namespace\f64(($l6 + 4312) & 0xFFFFFFFF);
B60:
$__bloodpdfEngineG0 = ($l6 + 4688) & 0xFFFFFFFF;
}
}
