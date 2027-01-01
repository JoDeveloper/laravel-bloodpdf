<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1074 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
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
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l2 = ($__bloodpdfEngineG0 - 1632) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
namespace\__fill($__bloodpdfEngineM, ($l2 + 1344) & 0xFFFFFFFF, 0, 48);
namespace\__fill($__bloodpdfEngineM, ($l2 + 1224) & 0xFFFFFFFF, 0, 48);
namespace\__fill($__bloodpdfEngineM, ($l2 + 1080) & 0xFFFFFFFF, 0, 48);
namespace\f65(($l2 + 632) & 0xFFFFFFFF, $l1);
$l4 = (namespace\__loadI64($l2 + 648));
namespace\__storeI64($l2 + 1600, $l4);
$l5 = (namespace\__loadI64($l2 + 640));
namespace\__storeI64($l2 + 1592, $l5);
namespace\__storeI64($l2 + 1584, (namespace\__loadI64($l2 + 632)));
F887::run(($l2 + 608) & 0xFFFFFFFF, ($l2 + 1584) & 0xFFFFFFFF);
$l6 = (namespace\__loadI64($l2 + 624));
namespace\__storeI64($l2 + 1576, $l6);
$l7 = (namespace\__loadI64($l2 + 616));
namespace\__storeI64($l2 + 1568, $l7);
namespace\__storeI32($l2 + 1564, (namespace\__loadI32($l2 + 612)));
$l1 = (namespace\__loadI32($l2 + 608));
namespace\__storeI32($l2 + 1560, $l1);
if (((((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $l5) !== 0))) { goto B57; }
if ((($l6 >= 1))) { goto B56; }
goto B53;
B57:
$l5 = namespace\__add64(((($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $l7), -4);
if ((((2 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B54; }
$t10 = ($l5 & 0xFFFFFFFF);
if ($t10 === 0) { goto B67; } elseif ($t10 === 1) { goto B54; } elseif ($t10 === 2) { goto B55; } else { goto B67; }
B67:
if ((((namespace\__loadI32(((($l6 < -6917529027641081856)) ? (($l2 + 1560) & 0xFFFFFFFF) : $l1))) !== 1701736302))) { goto B54; }
if ((($l6 < 1))) { goto B53; }
B56:
namespace\f64(($l2 + 1560) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l2 + 1600));
goto B53;
B55:
$l3 = (int)(((namespace\f21((($l6 < -6917529027641081856)) ? (($l2 + 1560) & 0xFFFFFFFF) : $l1, 1056004, 6)) === 0));
B54:
if ((($l6 < 1))) { goto B85; }
namespace\f64(($l2 + 1560) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l2 + 1600));
B85:
if ((($l3 === 0))) { goto B52; }
B53:
if ((($l4 < 1))) { goto B95; }
namespace\f64(($l2 + 1584) & 0xFFFFFFFF);
B95:
namespace\__storeI328($l0 + 24, 0);
namespace\__zero24($l0);
goto B51;
B52:
$l8 = ($l2 + 664) & 0xFFFFFFFF;
namespace\__zero24($l2 + 1536);
$t20 = namespace\__loadI64($l2 + 1592);
$l6 = (($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t20;
$l9 = ((($l2 + 656) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l10 = ($l2 + 712) & 0xFFFFFFFF;
$l11 = ((($l2 + 656) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l12 = ((($l2 + 1344) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l13 = ($l2 + 736) & 0xFFFFFFFF;
$l14 = ((($l2 + 1224) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l15 = ((($l2 + 1080) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B127; }
$t22 = namespace\__loadI32($l2 + 1584);
$l5 = (namespace\__loadI64($l2 + 1600));
$l1 = (((($l5 < -6917529027641081856)) ? (($l2 + 1584) & 0xFFFFFFFF) : $t22) + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l4))) { goto B135; }
$l3 = (namespace\__loadI328U($l1));
if ((($l3 > 32))) { goto B134; }
if (((((((namespace\__shru64(4294981120, $l3)) & 0xFFFFFFFF)) & 1) === 0))) { goto B134; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
continue 1;
}
B135:
if ((($l5 >= 1))) { goto B126; }
goto B125;
B134:
if ((($l3 === 34))) { goto B124; }
if ((($l3 === 39))) { goto B124; }
$l7 = ((($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l4;
$l5 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B122; }
$l3 = (namespace\__loadI328U($l1));
if ((($l3 === 40))) { goto B123; }
if ((($l3 > 32))) { goto B169; }
if (((((namespace\__shru64(4294981120, $l3)) & 0xFFFFFFFF)) & 1)) { goto B123; }
B169:
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
}
B127:
if ((((namespace\__loadI64($l2 + 1600)) < 1))) { goto B125; }
B126:
namespace\f64(($l2 + 1584) & 0xFFFFFFFF);
B125:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l2 + 1552)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l2 + 1544)));
namespace\__storeI64($l0, (namespace\__loadI64($l2 + 1536)));
namespace\__storeI328($l0 + 24, 1);
goto B51;
B124:
namespace\__zero24($l2 + 1512);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B203; }
$t42 = namespace\__loadI32($l2 + 1584);
$l16 = (((namespace\__loadI64($l2 + 1600)) < -6917529027641081856)) ? (($l2 + 1584) & 0xFFFFFFFF) : $t42;
$l17 = ($l4 & 0xFFFFFFFF);
$l18 = ($l16 + $l17) & 0xFFFFFFFF;
$l1 = (namespace\__loadI328U($l18));
if ((($l1 === $l3))) { goto B206; }
$l5 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
if ((($l1 !== 92))) { goto B218; }
if (((($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B217; }
B218:
namespace\f99(($l2 + 1512) & 0xFFFFFFFF, $l1);
$l4 = $l5;
continue 1;
B217:
$l1 = (namespace\__loadI328U((($l16 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l1 !== 110))) { goto B228; }
$l1 = 10;
goto B201;
B228:
if ((($l1 !== 116))) { goto B236; }
$l1 = 9;
goto B201;
B236:
if (((((F2108::run($l1)) & 255) !== 1))) { goto B201; }
$l19 = ($l18 + 1) & 0xFFFFFFFF;
$l1 = 0;
$l18 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l20 = (int)(!(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)));
if (($l20)) { goto B251; }
if ((($l1 > 5))) { goto B251; }
$l4 = (F2108::run((namespace\__loadI328U((($l19 + $l1) & 0xFFFFFFFF)))));
if (((($l4 & 255) !== 1))) { goto B250; }
if ((($l18 > 268435455))) { goto B264; }
$l20 = ($l18 << (4 & 31)) & 0xFFFFFFFF;
$l18 = ($l20 + ((($l4 & 0xFFFFFFFF)) >> (8 & 31))) & 0xFFFFFFFF;
if ((($l18 < $l20))) { goto B202; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
continue 1;
B264:
break;
}
namespace\f45(1000786436, 167);
namespace\__trap();
B251:
if ((($l20 === 0))) { goto B280; }
$l4 = $l5;
goto B248;
B280:
$l1 = ((($l17 + $l1) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
goto B249;
B250:
$l1 = ((($l17 + $l1) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
B249:
$l4 = (namespace\__loadI648U((($l16 + $l1) & 0xFFFFFFFF)));
$l4 = namespace\__add64($l5, ((((int)((($l4 ^ \PHP_INT_MIN) < (33 ^ \PHP_INT_MIN))))) & (namespace\__shru64(4294981120, $l4))));
B248:
$l1 = $l18 & 2095104;
if ((((($l18 + 4293853184) & 0xFFFFFFFF) < 4293853185))) { continue 1; }
if ((($l1 === 55296))) { continue 1; }
if ((($l18 > 127))) { goto B300; }
namespace\f99(($l2 + 1512) & 0xFFFFFFFF, $l18);
continue 1;
B300:
if ((($l18 > 2047))) { goto B306; }
namespace\f99(($l2 + 1512) & 0xFFFFFFFF, ($l18 >> (6 & 31)) | 4294967232);
namespace\f99(($l2 + 1512) & 0xFFFFFFFF, ($l18 & 63) | 4294967168);
continue 1;
B306:
if ((($l18 > 65535))) { goto B313; }
namespace\f99(($l2 + 1512) & 0xFFFFFFFF, ($l18 >> (12 & 31)) | 4294967264);
namespace\f99(($l2 + 1512) & 0xFFFFFFFF, (($l18 >> (6 & 31)) & 63) | 4294967168);
namespace\f99(($l2 + 1512) & 0xFFFFFFFF, ($l18 & 63) | 4294967168);
continue 1;
B313:
namespace\f99(($l2 + 1512) & 0xFFFFFFFF, ($l18 >> (18 & 31)) | 4294967280);
namespace\f99(($l2 + 1512) & 0xFFFFFFFF, (($l18 >> (12 & 31)) & 63) | 4294967168);
namespace\f99(($l2 + 1512) & 0xFFFFFFFF, (($l18 >> (6 & 31)) & 63) | 4294967168);
namespace\f99(($l2 + 1512) & 0xFFFFFFFF, ($l18 & 63) | 4294967168);
continue 1;
B206:
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
B203:
$l1 = (namespace\__loadI32($l2 + 1512));
$l5 = (namespace\__loadI64($l2 + 1520));
F682::run(($l2 + 584) & 0xFFFFFFFF, (($l5 === 0)) ? 1299392 : $l1, $l5);
namespace\__storeI64($l2 + 680, (namespace\__loadI64($l2 + 600)));
namespace\__storeI64($l2 + 672, (namespace\__loadI64($l2 + 592)));
namespace\__storeI64($l2 + 664, (namespace\__loadI64($l2 + 584)));
if ((((namespace\__loadI64($l2 + 1528)) === 0))) { goto B340; }
namespace\f85($l1);
B340:
namespace\__storeI328($l2 + 656, 0);
F2439::run(($l2 + 1536) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
continue 2;
B202:
namespace\f45(1000786436, 166);
namespace\__trap();
B201:
namespace\f99(($l2 + 1512) & 0xFFFFFFFF, $l1);
$l4 = (\is_int($v64 = $l4 + 2) ? $v64 : namespace\__add64($l4, 2));
continue 1;
}
B123:
$l7 = $l5;
B122:
namespace\f67(($l2 + 560) & 0xFFFFFFFF, ($l2 + 1584) & 0xFFFFFFFF, $l4, $l7);
$l21 = (namespace\__loadI64($l2 + 576));
namespace\__storeI64($l2 + 976, $l21);
namespace\__storeI64($l2 + 968, (namespace\__loadI64($l2 + 568)));
namespace\__storeI64($l2 + 960, (namespace\__loadI64($l2 + 560)));
F887::run(($l2 + 536) & 0xFFFFFFFF, ($l2 + 960) & 0xFFFFFFFF);
$l22 = (namespace\__loadI64($l2 + 552));
namespace\__storeI64($l2 + 1504, $l22);
namespace\__storeI64($l2 + 1496, (namespace\__loadI64($l2 + 544)));
namespace\__storeI64($l2 + 1488, (namespace\__loadI64($l2 + 536)));
if ((($l21 < 1))) { goto B376; }
namespace\f64(($l2 + 960) & 0xFFFFFFFF);
B376:
if ((!(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B381; }
$t82 = namespace\__loadI32($l2 + 1584);
$l16 = (((namespace\__loadI64($l2 + 1600)) < -6917529027641081856)) ? (($l2 + 1584) & 0xFFFFFFFF) : $t82;
if ((((namespace\__loadI328U((($l16 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 40))) { goto B381; }
$l20 = 1;
$l3 = 0;
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l4 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = ($l16 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l19 = $l3;
$l18 = $l19 & 255;
$l5 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = (int)((($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B395; }
if (((($l20 >= 0x80000000 ? $l20 - 0x100000000 : $l20) < namespace\__s32(1)))) { goto B395; }
$l3 = (namespace\__loadI328U($l1));
if ((($l18 === 0))) { goto B404; }
if ((($l3 !== 92))) { goto B416; }
if ((!namespace\__ltu64(((\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1))), $l6))) { goto B416; }
$l1 = ($l1 + 2) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 2) ? $v64 : namespace\__add64($l5, 2));
continue 1;
B416:
break;
}
$l3 = (($l3 === $l18)) ? 0 : $l19;
$l4 = $l5;
goto B403;
B404:
$t92 = ($l3 + 4294967262) & 0xFFFFFFFF;
if ($t92 === 0) { goto B403; } elseif ($t92 === 1) { goto B433; } elseif ($t92 === 2) { goto B433; } elseif ($t92 === 3) { goto B433; } elseif ($t92 === 4) { goto B433; } elseif ($t92 === 5) { goto B403; } elseif ($t92 === 6) { goto B431; } elseif ($t92 === 7) { goto B432; } else { goto B433; }
B433:
$l3 = 0;
goto B403;
B432:
$l3 = 0;
$l20 = ($l20 + 4294967295) & 0xFFFFFFFF;
if (($l20)) { goto B403; }
$l3 = 1;
goto B394;
B431:
$l1 = ($l20 + 1) & 0xFFFFFFFF;
if (((($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) < ($l20 >= 0x80000000 ? $l20 - 0x100000000 : $l20)))) { goto B402; }
$l3 = 0;
$l20 = $l1;
B403:
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
continue 1;
B402:
break;
}
namespace\f45(1000786436, 483);
namespace\__trap();
B395:
$l4 = $l5;
B394:
namespace\f67(($l2 + 512) & 0xFFFFFFFF, ($l2 + 1584) & 0xFFFFFFFF, $l7, $l4);
namespace\__storeI64($l2 + 952, (namespace\__loadI64($l2 + 528)));
namespace\__storeI64($l2 + 944, (namespace\__loadI64($l2 + 520)));
namespace\__storeI64($l2 + 936, (namespace\__loadI64($l2 + 512)));
namespace\f65(($l2 + 488) & 0xFFFFFFFF, ($l2 + 936) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l2 + 504));
$l7 = (namespace\__loadI64($l2 + 496));
$l1 = (namespace\__loadI32($l2 + 492));
$l18 = (namespace\__loadI32($l2 + 488));
if ((((namespace\__loadI64($l2 + 952)) < 1))) { goto B479; }
namespace\f64(($l2 + 936) & 0xFFFFFFFF);
B479:
namespace\__storeI64($l2 + 1480, $l5);
namespace\__storeI64($l2 + 1472, $l7);
namespace\__storeI32($l2 + 1468, $l1);
namespace\__storeI32($l2 + 1464, $l18);
if ((($l3 === 0))) { goto B489; }
$t105 = namespace\__loadI32($l2 + 1584);
$t107 = namespace\__loadI328U(((((((namespace\__loadI64($l2 + 1600)) < -6917529027641081856)) ? (($l2 + 1584) & 0xFFFFFFFF) : $t105) + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l4 = namespace\__add64($l4, (((int)(($t107 === 41)))));
B489:
$l1 = (namespace\f63(1239488, ($l2 + 1488) & 0xFFFFFFFF));
if ((($l22 < 1))) { goto B499; }
namespace\f64(($l2 + 1488) & 0xFFFFFFFF);
B499:
$t110 = $l1;
if ($t110 === 0) { goto B524; } elseif ($t110 === 1) { goto B523; } elseif ($t110 === 2) { goto B522; } elseif ($t110 === 3) { goto B521; } elseif ($t110 === 4) { goto B520; } elseif ($t110 === 5) { goto B521; } elseif ($t110 === 6) { goto B519; } elseif ($t110 === 7) { goto B518; } elseif ($t110 === 8) { goto B517; } elseif ($t110 === 9) { goto B516; } else { goto B515; }
B524:
F1028::run(($l2 + 656) & 0xFFFFFFFF, ($l2 + 1464) & 0xFFFFFFFF, 44);
if ((((namespace\__loadI64($l2 + 1480)) < 1))) { goto B529; }
namespace\f64(($l2 + 1464) & 0xFFFFFFFF);
B529:
$l22 = (namespace\__loadI64($l2 + 672));
$l1 = (namespace\__loadI32($l2 + 656));
$l5 = (namespace\__loadI64($l2 + 664));
if (((((int)(($l5 === 0))) === 0))) { goto B540; }
$l7 = 0;
$l21 = 4;
$l3 = 0;
$l18 = 1059201;
goto B539;
B540:
namespace\f65(($l2 + 32) & 0xFFFFFFFF, $l1);
$l7 = (namespace\__loadI64($l2 + 48));
$l21 = (namespace\__loadI64($l2 + 40));
$l3 = (namespace\__loadI32($l2 + 36));
$l18 = (namespace\__loadI32($l2 + 32));
B539:
namespace\__storeI64($l2 + 1456, $l7);
namespace\__storeI64($l2 + 1448, $l21);
namespace\__storeI32($l2 + 1444, $l3);
namespace\__storeI32($l2 + 1440, $l18);
if ((((1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B569; }
F887::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 1440) & 0xFFFFFFFF);
$l21 = (namespace\__loadI64($l2 + 24));
namespace\__storeI64($l2 + 928, $l21);
namespace\__storeI64($l2 + 920, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l2 + 912, (namespace\__loadI64($l2 + 8)));
$l3 = (namespace\f63(1239176, ($l2 + 912) & 0xFFFFFFFF));
if ((($l21 < 1))) { goto B582; }
namespace\f64(($l2 + 912) & 0xFFFFFFFF);
B582:
$t127 = $l3;
if ($t127 === 0) { goto B566; } elseif ($t127 === 1) { goto B565; } else { goto B568; }
B569:
$l3 = (F1099::run(($l1 + 24) & 0xFFFFFFFF));
namespace\f325($l1, $l5, $l22);
$l1 = $l3 & 255;
$l1 = (($l1 === 21)) ? 4 : $l1;
goto B567;
B568:
namespace\f325($l1, $l5, $l22);
$l1 = 4;
B567:
namespace\__storeI64($l8 + 16, (namespace\__loadI64($l2 + 1456)));
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l2 + 1448)));
namespace\__storeI64($l8, (namespace\__loadI64($l2 + 1440)));
namespace\__storeI328($l2 + 688, $l1);
namespace\__storeI328($l2 + 656, 5);
F2439::run(($l2 + 1536) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
continue 1;
B566:
if ((($l7 < 1))) { goto B611; }
namespace\f64(($l2 + 1440) & 0xFFFFFFFF);
B611:
namespace\f325($l1, $l5, $l22);
namespace\__storeI328($l2 + 656, 2);
F2439::run(($l2 + 1536) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
continue 1;
B565:
if ((($l7 < 1))) { goto B621; }
namespace\f64(($l2 + 1440) & 0xFFFFFFFF);
B621:
namespace\f325($l1, $l5, $l22);
namespace\__storeI328($l2 + 656, 1);
F2439::run(($l2 + 1536) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
continue 1;
B523:
F1028::run(($l2 + 656) & 0xFFFFFFFF, ($l2 + 1464) & 0xFFFFFFFF, 44);
if ((((namespace\__loadI64($l2 + 1480)) < 1))) { goto B632; }
namespace\f64(($l2 + 1464) & 0xFFFFFFFF);
B632:
$l7 = (namespace\__loadI64($l2 + 672));
$l1 = (namespace\__loadI32($l2 + 656));
$l5 = (namespace\__loadI64($l2 + 664));
if (((($l5 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B514; }
$l3 = 4;
if ((($l5 === 2))) { goto B647; }
$l3 = (F1099::run(($l1 + 48) & 0xFFFFFFFF)) & 255;
$l3 = (($l3 === 21)) ? 4 : $l3;
B647:
namespace\f65(($l2 + 104) & 0xFFFFFFFF, $l1);
namespace\__storeI64($l2 + 680, (namespace\__loadI64($l2 + 120)));
namespace\__storeI64($l2 + 672, (namespace\__loadI64($l2 + 112)));
namespace\__storeI64($l2 + 664, (namespace\__loadI64($l2 + 104)));
namespace\f65(($l2 + 80) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$l21 = (namespace\__loadI64($l2 + 80));
$l22 = (namespace\__loadI64($l2 + 88));
$l23 = (namespace\__loadI64($l2 + 96));
namespace\f325($l1, $l5, $l7);
namespace\__storeI64($l2 + 904, $l23);
namespace\__storeI64($l2 + 896, $l22);
namespace\__storeI64($l2 + 888, $l21);
F1660::run(($l2 + 56) & 0xFFFFFFFF, ($l2 + 888) & 0xFFFFFFFF);
namespace\__storeI64($l2 + 704, (namespace\__loadI64($l2 + 72)));
namespace\__storeI64($l2 + 696, (namespace\__loadI64($l2 + 64)));
namespace\__storeI64($l2 + 688, (namespace\__loadI64($l2 + 56)));
if ((((namespace\__loadI64($l2 + 904)) < 1))) { goto B679; }
namespace\f64(($l2 + 888) & 0xFFFFFFFF);
B679:
namespace\__storeI328($l2 + 712, $l3);
namespace\__storeI328($l2 + 656, 6);
F2439::run(($l2 + 1536) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
continue 1;
B522:
F1660::run(($l2 + 128) & 0xFFFFFFFF, ($l2 + 1464) & 0xFFFFFFFF);
namespace\__storeI64($l2 + 680, (namespace\__loadI64($l2 + 144)));
namespace\__storeI64($l2 + 672, (namespace\__loadI64($l2 + 136)));
namespace\__storeI64($l2 + 664, (namespace\__loadI64($l2 + 128)));
if ((((namespace\__loadI64($l2 + 1480)) < 1))) { goto B697; }
namespace\f64(($l2 + 1464) & 0xFFFFFFFF);
B697:
namespace\__storeI328($l2 + 656, 3);
F2439::run(($l2 + 1536) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
continue 1;
B521:
F1028::run(($l2 + 656) & 0xFFFFFFFF, ($l2 + 1464) & 0xFFFFFFFF, 44);
if ((((namespace\__loadI64($l2 + 1480)) < 1))) { goto B708; }
namespace\f64(($l2 + 1464) & 0xFFFFFFFF);
B708:
$l7 = (namespace\__loadI64($l2 + 672));
$l3 = (namespace\__loadI32($l2 + 656));
$l5 = (namespace\__loadI64($l2 + 664));
if ((($l5 === 0))) { goto B513; }
namespace\f65(($l2 + 200) & 0xFFFFFFFF, $l3);
$l21 = (namespace\__loadI64($l2 + 216));
namespace\__storeI64($l2 + 1432, $l21);
$l22 = (namespace\__loadI64($l2 + 208));
namespace\__storeI64($l2 + 1424, $l22);
namespace\__storeI64($l2 + 1416, (namespace\__loadI64($l2 + 200)));
$l18 = 0;
if ((($l5 === 1))) { goto B732; }
namespace\f65(($l2 + 176) & 0xFFFFFFFF, ($l3 + 24) & 0xFFFFFFFF);
$l23 = (namespace\__loadI64($l2 + 192));
namespace\__storeI64($l2 + 672, $l23);
namespace\__storeI64($l2 + 664, (namespace\__loadI64($l2 + 184)));
namespace\__storeI64($l2 + 656, (namespace\__loadI64($l2 + 176)));
F887::run(($l2 + 152) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
$l24 = (namespace\__loadI64($l2 + 168));
namespace\__storeI64($l2 + 1624, $l24);
namespace\__storeI64($l2 + 1616, (namespace\__loadI64($l2 + 160)));
namespace\__storeI64($l2 + 1608, (namespace\__loadI64($l2 + 152)));
if ((($l23 < 1))) { goto B751; }
namespace\f64(($l2 + 656) & 0xFFFFFFFF);
B751:
$l18 = (namespace\f63(1239656, ($l2 + 1608) & 0xFFFFFFFF));
if ((($l24 < 1))) { goto B758; }
namespace\f64(($l2 + 1608) & 0xFFFFFFFF);
B758:
$l18 = (($l18 < 3)) ? (($l18 + 1) & 0xFFFFFFFF) : 0;
B732:
namespace\f325($l3, $l5, $l7);
if ((($l1 !== 3))) { goto B766; }
namespace\__storeI64($l9, (namespace\__loadI64($l2 + 1416)));
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l2 + 1424)));
namespace\__storeI64($l9 + 16, (namespace\__loadI64($l2 + 1432)));
namespace\__storeI328($l2 + 656, 4);
namespace\__storeI328($l2 + 688, $l18);
F2439::run(($l2 + 1536) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
continue 1;
B766:
if (((((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $l22) === 0))) { goto B780; }
namespace\__storeI64($l9, (namespace\__loadI64($l2 + 1416)));
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l2 + 1424)));
namespace\__storeI64($l9 + 16, (namespace\__loadI64($l2 + 1432)));
namespace\__storeI328($l2 + 656, 11);
namespace\__storeI328($l2 + 688, $l18);
F2439::run(($l2 + 1536) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
continue 1;
B780:
if ((($l21 < 1))) { continue 1; }
namespace\f64(($l2 + 1416) & 0xFFFFFFFF);
continue 1;
B520:
namespace\f65(($l2 + 248) & 0xFFFFFFFF, ($l2 + 1464) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l2 + 264));
$l7 = (namespace\__loadI64($l2 + 256));
$l1 = (namespace\__loadI32($l2 + 252));
$l3 = (namespace\__loadI32($l2 + 248));
if ((((namespace\__loadI64($l2 + 1480)) < 1))) { goto B808; }
namespace\f64(($l2 + 1464) & 0xFFFFFFFF);
B808:
namespace\__storeI64($l2 + 872, $l7);
namespace\__storeI32($l2 + 868, $l1);
namespace\__storeI32($l2 + 864, $l3);
namespace\__storeI64($l2 + 880, $l5);
F887::run(($l2 + 224) & 0xFFFFFFFF, ($l2 + 864) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l2 + 240));
namespace\__storeI64($l2 + 1408, $l7);
namespace\__storeI64($l2 + 1400, (namespace\__loadI64($l2 + 232)));
namespace\__storeI64($l2 + 1392, (namespace\__loadI64($l2 + 224)));
if ((($l5 < 1))) { goto B826; }
namespace\f64(($l2 + 864) & 0xFFFFFFFF);
B826:
$l1 = (namespace\f63(1239680, ($l2 + 1392) & 0xFFFFFFFF));
if ((($l7 < 1))) { goto B833; }
namespace\f64(($l2 + 1392) & 0xFFFFFFFF);
B833:
$t198 = $l1;
if ($t198 === 0) { goto B841; } elseif ($t198 === 1) { goto B840; } elseif ($t198 === 2) { goto B839; } else { goto B838; }
B841:
namespace\__store24($l2 + 664, 0, 18, 1060944);
namespace\__storeI328($l2 + 656, 0);
F2439::run(($l2 + 1536) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
continue 1;
B840:
namespace\__store24($l2 + 664, 0, 17, 1060906);
namespace\__storeI328($l2 + 656, 0);
F2439::run(($l2 + 1536) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
continue 1;
B839:
namespace\__store24($l2 + 664, 0, 24, 1060881);
namespace\__storeI328($l2 + 656, 0);
F2439::run(($l2 + 1536) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
continue 1;
B838:
namespace\__store24($l2 + 664, 0, 11, 1060869);
namespace\__storeI328($l2 + 656, 0);
F2439::run(($l2 + 1536) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
continue 1;
B519:
F1028::run(($l2 + 656) & 0xFFFFFFFF, ($l2 + 1464) & 0xFFFFFFFF, 44);
if ((((namespace\__loadI64($l2 + 1480)) < 1))) { goto B878; }
namespace\f64(($l2 + 1464) & 0xFFFFFFFF);
B878:
$l7 = (namespace\__loadI64($l2 + 672));
$l1 = (namespace\__loadI32($l2 + 656));
$l5 = (namespace\__loadI64($l2 + 664));
if (((($l5 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B512; }
F2440::run(($l2 + 1344) & 0xFFFFFFFF, $l1);
$l21 = (namespace\__loadI64($l12));
namespace\__storeI64($l12, 0);
$l22 = (namespace\__loadI64($l12 + 8));
namespace\__storeI64($l12 + 8, 0);
$l23 = (namespace\__loadI64($l12 + 16));
namespace\__storeI64($l12 + 16, 0);
namespace\__storeI64($l2 + 1336, (namespace\__loadI64($l2 + 1360)));
namespace\__storeI64($l2 + 1328, (namespace\__loadI64($l2 + 1352)));
namespace\__storeI64($l2 + 1320, (namespace\__loadI64($l2 + 1344)));
namespace\__storeI64($l2 + 1344, 0);
namespace\__storeI64($l2 + 1352, 0);
namespace\__storeI64($l2 + 1360, 0);
namespace\__storeI64($l2 + 1296, $l21);
namespace\__storeI64($l2 + 1304, $l22);
namespace\__storeI64($l2 + 1312, $l23);
namespace\f65(($l2 + 272) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$l21 = (namespace\__loadI64($l2 + 288));
namespace\__storeI64($l2 + 1288, $l21);
$l22 = (namespace\__loadI64($l2 + 280));
namespace\__storeI64($l2 + 1280, $l22);
namespace\__storeI64($l2 + 1272, (namespace\__loadI64($l2 + 272)));
if ((($l5 === 2))) { goto B924; }
$l3 = (F1099::run(($l1 + 48) & 0xFFFFFFFF));
namespace\f325($l1, $l5, $l7);
$l1 = $l3 & 255;
$l1 = (($l1 === 21)) ? 4 : $l1;
goto B923;
B924:
namespace\f325($l1, 2, $l7);
$l1 = 4;
B923:
if (((((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $l22) === 0))) { goto B937; }
namespace\__storeI64($l9, (namespace\__loadI64($l2 + 1320)));
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l2 + 1328)));
namespace\__storeI64($l9 + 16, (namespace\__loadI64($l2 + 1336)));
namespace\__storeI64($l11, (namespace\__loadI64($l2 + 1296)));
namespace\__storeI64($l11 + 8, (namespace\__loadI64($l2 + 1304)));
namespace\__storeI64($l11 + 16, (namespace\__loadI64($l2 + 1312)));
namespace\__storeI64($l10, (namespace\__loadI64($l2 + 1272)));
namespace\__storeI64($l10 + 8, (namespace\__loadI64($l2 + 1280)));
namespace\__storeI64($l10 + 16, (namespace\__loadI64($l2 + 1288)));
namespace\__storeI328($l2 + 656, 12);
namespace\__storeI328($l2 + 736, $l1);
F2439::run(($l2 + 1536) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
continue 1;
B937:
if ((($l21 < 1))) { goto B963; }
namespace\f64(($l2 + 1272) & 0xFFFFFFFF);
B963:
if ((((namespace\__loadI64($l2 + 1312)) < 1))) { goto B968; }
namespace\f64(($l2 + 1296) & 0xFFFFFFFF);
B968:
if ((((namespace\__loadI64($l2 + 1336)) < 1))) { continue 1; }
namespace\f64(($l2 + 1320) & 0xFFFFFFFF);
continue 1;
B518:
F1028::run(($l2 + 656) & 0xFFFFFFFF, ($l2 + 1464) & 0xFFFFFFFF, 44);
if ((((namespace\__loadI64($l2 + 1480)) < 1))) { goto B981; }
namespace\f64(($l2 + 1464) & 0xFFFFFFFF);
B981:
$l7 = (namespace\__loadI64($l2 + 672));
$l1 = (namespace\__loadI32($l2 + 656));
$l5 = (namespace\__loadI64($l2 + 664));
if (((($l5 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN)))) { goto B511; }
F2440::run(($l2 + 1224) & 0xFFFFFFFF, $l1);
$l21 = (namespace\__loadI64($l14));
namespace\__storeI64($l14, 0);
$l22 = (namespace\__loadI64($l14 + 8));
namespace\__storeI64($l14 + 8, 0);
$l23 = (namespace\__loadI64($l14 + 16));
namespace\__storeI64($l14 + 16, 0);
namespace\__storeI64($l2 + 1216, (namespace\__loadI64($l2 + 1240)));
namespace\__storeI64($l2 + 1208, (namespace\__loadI64($l2 + 1232)));
namespace\__storeI64($l2 + 1200, (namespace\__loadI64($l2 + 1224)));
namespace\__storeI64($l2 + 1224, 0);
namespace\__storeI64($l2 + 1232, 0);
namespace\__storeI64($l2 + 1240, 0);
namespace\__storeI64($l2 + 1176, $l21);
namespace\__storeI64($l2 + 1184, $l22);
namespace\__storeI64($l2 + 1192, $l23);
namespace\f65(($l2 + 344) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$l21 = (namespace\__loadI64($l2 + 360));
namespace\__storeI64($l2 + 1168, $l21);
$l22 = (namespace\__loadI64($l2 + 352));
namespace\__storeI64($l2 + 1160, $l22);
namespace\__storeI64($l2 + 1152, (namespace\__loadI64($l2 + 344)));
namespace\f65(($l2 + 320) & 0xFFFFFFFF, ($l1 + 48) & 0xFFFFFFFF);
namespace\__storeI64($l2 + 856, (namespace\__loadI64($l2 + 336)));
namespace\__storeI64($l2 + 848, (namespace\__loadI64($l2 + 328)));
namespace\__storeI64($l2 + 840, (namespace\__loadI64($l2 + 320)));
F1660::run(($l2 + 296) & 0xFFFFFFFF, ($l2 + 840) & 0xFFFFFFFF);
$l23 = (namespace\__loadI64($l2 + 312));
namespace\__storeI64($l2 + 1144, $l23);
namespace\__storeI64($l2 + 1136, (namespace\__loadI64($l2 + 304)));
namespace\__storeI64($l2 + 1128, (namespace\__loadI64($l2 + 296)));
if ((((namespace\__loadI64($l2 + 856)) < 1))) { goto B1041; }
namespace\f64(($l2 + 840) & 0xFFFFFFFF);
B1041:
if ((($l5 === 3))) { goto B1048; }
$l3 = (F1099::run(($l1 + 72) & 0xFFFFFFFF));
namespace\f325($l1, $l5, $l7);
$l1 = $l3 & 255;
$l1 = (($l1 === 21)) ? 4 : $l1;
goto B1047;
B1048:
namespace\f325($l1, 3, $l7);
$l1 = 4;
B1047:
if (((((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $l22) === 0))) { goto B1061; }
namespace\__storeI64($l9, (namespace\__loadI64($l2 + 1200)));
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l2 + 1208)));
namespace\__storeI64($l9 + 16, (namespace\__loadI64($l2 + 1216)));
namespace\__storeI64($l11, (namespace\__loadI64($l2 + 1176)));
namespace\__storeI64($l11 + 8, (namespace\__loadI64($l2 + 1184)));
namespace\__storeI64($l11 + 16, (namespace\__loadI64($l2 + 1192)));
namespace\__storeI64($l10, (namespace\__loadI64($l2 + 1152)));
namespace\__storeI64($l10 + 8, (namespace\__loadI64($l2 + 1160)));
namespace\__storeI64($l10 + 16, (namespace\__loadI64($l2 + 1168)));
namespace\__storeI328($l2 + 656, 13);
namespace\__storeI64($l13 + 16, (namespace\__loadI64($l2 + 1144)));
namespace\__storeI64($l13 + 8, (namespace\__loadI64($l2 + 1136)));
namespace\__storeI64($l13, (namespace\__loadI64($l2 + 1128)));
namespace\__storeI328($l2 + 760, $l1);
F2439::run(($l2 + 1536) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
continue 1;
B1061:
if ((($l23 < 1))) { goto B1093; }
namespace\f64(($l2 + 1128) & 0xFFFFFFFF);
B1093:
if ((($l21 < 1))) { goto B1098; }
namespace\f64(($l2 + 1152) & 0xFFFFFFFF);
B1098:
if ((((namespace\__loadI64($l2 + 1192)) < 1))) { goto B1103; }
namespace\f64(($l2 + 1176) & 0xFFFFFFFF);
B1103:
if ((((namespace\__loadI64($l2 + 1216)) < 1))) { continue 1; }
namespace\f64(($l2 + 1200) & 0xFFFFFFFF);
continue 1;
B517:
F1028::run(($l2 + 656) & 0xFFFFFFFF, ($l2 + 1464) & 0xFFFFFFFF, 44);
if ((((namespace\__loadI64($l2 + 1480)) < 1))) { goto B1116; }
namespace\f64(($l2 + 1464) & 0xFFFFFFFF);
B1116:
$l5 = (namespace\__loadI64($l2 + 672));
$l1 = (namespace\__loadI32($l2 + 656));
$l7 = (namespace\__loadI64($l2 + 664));
if ((($l7 === 0))) { goto B510; }
F2440::run(($l2 + 1080) & 0xFFFFFFFF, $l1);
$l21 = (namespace\__loadI64($l15));
namespace\__storeI64($l15, 0);
$l22 = (namespace\__loadI64($l15 + 8));
namespace\__storeI64($l15 + 8, 0);
$l23 = (namespace\__loadI64($l15 + 16));
namespace\__storeI64($l15 + 16, 0);
namespace\__storeI64($l2 + 1072, (namespace\__loadI64($l2 + 1096)));
namespace\__storeI64($l2 + 1064, (namespace\__loadI64($l2 + 1088)));
namespace\__storeI64($l2 + 1056, (namespace\__loadI64($l2 + 1080)));
namespace\__storeI64($l2 + 1080, 0);
namespace\__storeI64($l2 + 1088, 0);
namespace\__storeI64($l2 + 1096, 0);
namespace\__storeI64($l2 + 1032, $l21);
namespace\__storeI64($l2 + 1040, $l22);
namespace\__storeI64($l2 + 1048, $l23);
if ((($l7 === 1))) { goto B509; }
namespace\f65(($l2 + 392) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$l22 = (namespace\__loadI64($l2 + 392));
$l23 = (namespace\__loadI64($l2 + 400));
$l21 = (namespace\__loadI64($l2 + 408));
namespace\f325($l1, $l7, $l5);
namespace\__storeI64($l2 + 832, $l21);
namespace\__storeI64($l2 + 824, $l23);
namespace\__storeI64($l2 + 816, $l22);
F887::run(($l2 + 368) & 0xFFFFFFFF, ($l2 + 816) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l2 + 384));
namespace\__storeI64($l2 + 808, $l5);
namespace\__storeI64($l2 + 800, (namespace\__loadI64($l2 + 376)));
namespace\__storeI64($l2 + 792, (namespace\__loadI64($l2 + 368)));
if ((($l21 < 1))) { goto B1173; }
namespace\f64(($l2 + 816) & 0xFFFFFFFF);
B1173:
$l3 = (namespace\f63(1239680, ($l2 + 792) & 0xFFFFFFFF));
if ((($l5 < 1))) { goto B1180; }
namespace\f64(($l2 + 792) & 0xFFFFFFFF);
B1180:
$l1 = 0;
if ((($l3 >= 3))) { goto B504; }
$l1 = ($l3 + 1) & 0xFFFFFFFF;
goto B504;
B516:
namespace\f65(($l2 + 464) & 0xFFFFFFFF, ($l2 + 1464) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l2 + 480));
namespace\__storeI64($l2 + 784, $l5);
namespace\__storeI64($l2 + 776, (namespace\__loadI64($l2 + 472)));
namespace\__storeI64($l2 + 768, (namespace\__loadI64($l2 + 464)));
F887::run(($l2 + 440) & 0xFFFFFFFF, ($l2 + 768) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l2 + 456));
namespace\__storeI64($l2 + 1024, $l7);
namespace\__storeI64($l2 + 1016, (namespace\__loadI64($l2 + 448)));
namespace\__storeI64($l2 + 1008, (namespace\__loadI64($l2 + 440)));
if ((($l5 < 1))) { goto B1207; }
namespace\f64(($l2 + 768) & 0xFFFFFFFF);
B1207:
$l1 = (namespace\f63(1239344, ($l2 + 1008) & 0xFFFFFFFF));
if ((($l7 < 1))) { goto B1214; }
namespace\f64(($l2 + 1008) & 0xFFFFFFFF);
B1214:
$t307 = $l1;
if ($t307 === 0) { goto B1222; } elseif ($t307 === 1) { goto B1221; } elseif ($t307 === 2) { goto B1220; } else { goto B1219; }
B1222:
if ((((namespace\__loadI64($l2 + 1480)) < 1))) { goto B1226; }
namespace\f64(($l2 + 1464) & 0xFFFFFFFF);
B1226:
namespace\__store24($l2 + 984, 0, 2, 1094613);
goto B506;
B1221:
if ((((namespace\__loadI64($l2 + 1480)) < 1))) { goto B1238; }
namespace\f64(($l2 + 1464) & 0xFFFFFFFF);
B1238:
namespace\__store24($l2 + 984, 0, 1, 1060961);
goto B506;
B1220:
if ((((namespace\__loadI64($l2 + 1480)) < 1))) { goto B1250; }
namespace\f64(($l2 + 1464) & 0xFFFFFFFF);
B1250:
namespace\__store24($l2 + 984, 0, 1, 1094620);
goto B506;
B1219:
F1660::run(($l2 + 416) & 0xFFFFFFFF, ($l2 + 1464) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l2 + 432));
namespace\__storeI64($l2 + 1000, $l5);
$l7 = (namespace\__loadI64($l2 + 424));
namespace\__storeI64($l2 + 992, $l7);
namespace\__storeI64($l2 + 984, (namespace\__loadI64($l2 + 416)));
if ((((namespace\__loadI64($l2 + 1480)) > 0))) { goto B508; }
goto B507;
B515:
if ((((namespace\__loadI64($l2 + 1480)) < 1))) { continue 1; }
namespace\f64(($l2 + 1464) & 0xFFFFFFFF);
continue 1;
B514:
namespace\f325($l1, $l5, $l7);
continue 1;
B513:
namespace\f325($l3, 0, $l7);
continue 1;
B512:
namespace\f325($l1, $l5, $l7);
continue 1;
B511:
namespace\f325($l1, $l5, $l7);
continue 1;
B510:
namespace\f325($l1, 0, $l5);
continue 1;
B509:
namespace\f325($l1, 1, $l5);
$l1 = 0;
goto B504;
B508:
namespace\f64(($l2 + 1464) & 0xFFFFFFFF);
B507:
if (((((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l7) === 0))) { goto B505; }
B506:
namespace\__storeI64($l9, (namespace\__loadI64($l2 + 984)));
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l2 + 992)));
namespace\__storeI64($l9 + 16, (namespace\__loadI64($l2 + 1000)));
namespace\__storeI328($l2 + 656, 15);
F2439::run(($l2 + 1536) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
continue 1;
B505:
if ((($l5 < 1))) { continue 1; }
namespace\f64(($l2 + 984) & 0xFFFFFFFF);
continue 1;
B504:
namespace\__storeI64($l9, (namespace\__loadI64($l2 + 1056)));
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l2 + 1064)));
namespace\__storeI64($l9 + 16, (namespace\__loadI64($l2 + 1072)));
namespace\__storeI64($l11, (namespace\__loadI64($l2 + 1032)));
namespace\__storeI64($l11 + 8, (namespace\__loadI64($l2 + 1040)));
namespace\__storeI64($l11 + 16, (namespace\__loadI64($l2 + 1048)));
namespace\__storeI328($l2 + 656, 14);
namespace\__storeI328($l2 + 712, $l1);
F2439::run(($l2 + 1536) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
continue 1;
B381:
$l1 = (namespace\f63(1239440, ($l2 + 1488) & 0xFFFFFFFF));
if ((($l22 < 1))) { goto B1340; }
namespace\f64(($l2 + 1488) & 0xFFFFFFFF);
B1340:
$t334 = $l1;
if ($t334 === 0) { goto B1349; } elseif ($t334 === 1) { goto B1348; } elseif ($t334 === 2) { goto B1347; } elseif ($t334 === 3) { goto B1346; } else { goto B1345; }
B1349:
namespace\__storeI328($l2 + 656, 7);
F2439::run(($l2 + 1536) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
$l4 = $l7;
continue 1;
B1348:
namespace\__storeI328($l2 + 656, 8);
F2439::run(($l2 + 1536) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
$l4 = $l7;
continue 1;
B1347:
namespace\__storeI328($l2 + 656, 9);
F2439::run(($l2 + 1536) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
$l4 = $l7;
continue 1;
B1346:
namespace\__storeI328($l2 + 656, 10);
F2439::run(($l2 + 1536) & 0xFFFFFFFF, ($l2 + 656) & 0xFFFFFFFF);
$l4 = $l7;
continue 1;
B1345:
$l4 = namespace\__add64($l7, (((int)(($l7 === $l4)))));
continue 1;
}
B51:
$__bloodpdfEngineG0 = ($l2 + 1632) & 0xFFFFFFFF;
}
}
