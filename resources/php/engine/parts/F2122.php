<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2122 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l4 = ($__bloodpdfEngineG0 - 1568) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\__fill($__bloodpdfEngineM, ($l4 + 928) & 0xFFFFFFFF, 0, 40);
namespace\__fill($__bloodpdfEngineM, ($l4 + 888) & 0xFFFFFFFF, 0, 40);
namespace\__storeI3216($l4 + 692, 0);
namespace\__storeI32($l4 + 688, 0);
namespace\__storeI64($l4 + 1244, 0);
namespace\__storeI32($l4 + 1240, 1098293);
namespace\__storeI64($l4 + 1252, 0);
namespace\__storeI32($l4 + 1260, 0);
namespace\__storeI64($l4 + 1216, 0);
namespace\__storeI64($l4 + 1224, 0);
namespace\__storeI64($l4 + 1232, 0);
namespace\__storeI64($l4 + 1192, 0);
namespace\__storeI64($l4 + 1200, 0);
namespace\__storeI64($l4 + 1208, 0);
namespace\__storeI64($l4 + 1168, 0);
namespace\__storeI64($l4 + 1176, 0);
namespace\__storeI64($l4 + 1184, 0);
namespace\__zero24($l4 + 1144);
$l5 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
$l6 = (int)(($l5 < -6917529027641081856));
$l5 = ($l6) ? (((($l5 >> 56) & 255)) & 31) : $t1;
$t2 = namespace\__loadI32($l1);
$l7 = ($l6) ? $l1 : $t2;
$l8 = ($l3 + 1) & 0xFFFFFFFF;
$l9 = ($l0 + 8) & 0xFFFFFFFF;
$l10 = ((($l4 + 856) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l11 = ((($l4 + 1360) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l12 = (($l4 + 1520) & 0xFFFFFFFF) | 4;
$l13 = ((($l4 + 928) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l14 = ((($l4 + 888) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l15 = ((($l4 + 792) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l16 = (($l4 + 968) & 0xFFFFFFFF) | 4;
$l17 = ((($l4 + 792) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l18 = 1;
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l20 = (namespace\__loadI64($l2));
if ((!(($l20 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B91; }
$l6 = (namespace\__loadI328U((($l7 + (($l20 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l6 > 32))) { goto B96; }
if (((((namespace\__shru64(4294981120, $l6)) & 0xFFFFFFFF)) & 1)) { goto B91; }
B96:
$t8 = ($l6 + 4294967261) & 0xFFFFFFFF;
if ($t8 === 0) { goto B106; } elseif ($t8 === 1) { goto B108; } elseif ($t8 === 2) { goto B108; } elseif ($t8 === 3) { goto B108; } elseif ($t8 === 4) { goto B108; } elseif ($t8 === 5) { goto B108; } elseif ($t8 === 6) { goto B108; } elseif ($t8 === 7) { goto B107; } elseif ($t8 === 8) { goto B91; } elseif ($t8 === 9) { goto B91; } elseif ($t8 === 10) { goto B108; } elseif ($t8 === 11) { goto B105; } else { goto B109; }
B109:
$t9 = ($l6 + 4294967238) & 0xFFFFFFFF;
if ($t9 === 0) { goto B87; } elseif ($t9 === 1) { goto B108; } elseif ($t9 === 2) { goto B108; } elseif ($t9 === 3) { goto B108; } elseif ($t9 === 4) { goto B91; } else { goto B113; }
B113:
if ((($l6 === 91))) { goto B104; }
if ((($l6 === 126))) { goto B91; }
B108:
if ((((((($l6 & 223) + 4294967231) & 0xFFFFFFFF) & 255) < 26))) { goto B89; }
$t13 = ($l6 + 4294967204) & 0xFFFFFFFF;
if ($t13 === 0) { goto B89; } elseif ($t13 === 1) { goto B88; } elseif ($t13 === 2) { goto B88; } elseif ($t13 === 3) { goto B89; } else { goto B90; }
B107:
namespace\__storeI64($l2, (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1)));
$l18 = 0;
continue 1;
B106:
namespace\__storeI64($l2, (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1)));
F2128::run(($l4 + 56) & 0xFFFFFFFF, $l1, $l2);
$l20 = (namespace\__loadI64($l4 + 72));
namespace\__storeI64($l4 + 1136, $l20);
$l21 = (namespace\__loadI64($l4 + 64));
namespace\__storeI64($l4 + 1128, $l21);
namespace\__storeI64($l4 + 1120, (namespace\__loadI64($l4 + 56)));
if (((((($l20 < -6917529027641081856)) ? (((($l20 >> 56) & 255)) & 31) : $l21) === 0))) { goto B141; }
$l6 = (namespace\f69(($l4 + 1216) & 0xFFFFFFFF, 24, 3061604525));
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l4 + 1136)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l4 + 1128)));
namespace\__storeI64($l6, (namespace\__loadI64($l4 + 1120)));
$l18 = 0;
continue 1;
B141:
if ((($l20 < 1))) { goto B155; }
namespace\f64(($l4 + 1120) & 0xFFFFFFFF);
B155:
$t23 = namespace\__loadI32($l4 + 1144);
$t24 = namespace\__loadI64($l4 + 1152);
$t25 = namespace\__loadI64($l4 + 1160);
F2129::run($t23, $t24, $t25);
$t26 = namespace\__loadI32($l4 + 1168);
$t27 = namespace\__loadI64($l4 + 1176);
$t28 = namespace\__loadI64($l4 + 1184);
F2130::run($t26, $t27, $t28);
$t29 = namespace\__loadI32($l4 + 1192);
$t30 = namespace\__loadI64($l4 + 1200);
$t31 = namespace\__loadI64($l4 + 1208);
namespace\f315($t29, $t30, $t31);
$t32 = namespace\__loadI32($l4 + 1216);
$t33 = namespace\__loadI64($l4 + 1224);
$t34 = namespace\__loadI64($l4 + 1232);
namespace\f315($t32, $t33, $t34);
$l6 = 0;
if ((((namespace\__loadI64($l4 + 1256)) < 1))) { goto B75; }
namespace\f64(($l4 + 1240) & 0xFFFFFFFF);
goto B75;
B105:
namespace\__storeI64($l2, (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1)));
F2128::run(($l4 + 80) & 0xFFFFFFFF, $l1, $l2);
$l20 = (namespace\__loadI64($l4 + 96));
namespace\__storeI64($l4 + 1112, $l20);
$l21 = (namespace\__loadI64($l4 + 88));
namespace\__storeI64($l4 + 1104, $l21);
namespace\__storeI64($l4 + 1096, (namespace\__loadI64($l4 + 80)));
if (((((($l20 < -6917529027641081856)) ? (((($l20 >> 56) & 255)) & 31) : $l21) === 0))) { goto B193; }
$l6 = (namespace\f69(($l4 + 1192) & 0xFFFFFFFF, 24, 3061604525));
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l4 + 1112)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l4 + 1104)));
namespace\__storeI64($l6, (namespace\__loadI64($l4 + 1096)));
$l18 = 0;
continue 1;
B193:
if ((($l20 < 1))) { goto B207; }
namespace\f64(($l4 + 1096) & 0xFFFFFFFF);
B207:
$t46 = namespace\__loadI32($l4 + 1144);
$t47 = namespace\__loadI64($l4 + 1152);
$t48 = namespace\__loadI64($l4 + 1160);
F2129::run($t46, $t47, $t48);
$t49 = namespace\__loadI32($l4 + 1168);
$t50 = namespace\__loadI64($l4 + 1176);
$t51 = namespace\__loadI64($l4 + 1184);
F2130::run($t49, $t50, $t51);
$t52 = namespace\__loadI32($l4 + 1192);
$t53 = namespace\__loadI64($l4 + 1200);
$t54 = namespace\__loadI64($l4 + 1208);
namespace\f315($t52, $t53, $t54);
$t55 = namespace\__loadI32($l4 + 1216);
$t56 = namespace\__loadI64($l4 + 1224);
$t57 = namespace\__loadI64($l4 + 1232);
namespace\f315($t55, $t56, $t57);
$l6 = 0;
if ((((namespace\__loadI64($l4 + 1256)) < 1))) { goto B75; }
namespace\f64(($l4 + 1240) & 0xFFFFFFFF);
goto B75;
B104:
$l22 = 0;
$l23 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
$l21 = $l23;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l24 = $l21;
$l25 = ($l24 & 0xFFFFFFFF);
$l6 = ($l7 + $l25) & 0xFFFFFFFF;
$l26 = $l22 & 255;
$l20 = $l24;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l20 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B246; }
$l18 = (namespace\__loadI328U($l6));
if ((($l26 === 0))) { goto B247; }
$l21 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
if ((($l18 !== 92))) { goto B257; }
if ((!(($l21 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B257; }
$l6 = ($l6 + 2) & 0xFFFFFFFF;
$l20 = (\is_int($v64 = $l20 + 2) ? $v64 : namespace\__add64($l20, 2));
continue 1;
B257:
break;
}
$l22 = (($l18 === $l26)) ? 0 : $l22;
continue 1;
B247:
$l21 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
if ((($l18 !== 92))) { goto B273; }
if ((!(($l21 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B273; }
$l21 = (\is_int($v64 = $l24 + 2) ? $v64 : namespace\__add64($l24, 2));
goto B272;
B273:
$l22 = $l18;
if ((($l18 === 34))) { continue 1; }
$l22 = $l18;
if ((($l18 === 39))) { continue 1; }
if ((($l18 === 93))) { goto B238; }
B272:
$l22 = 0;
continue 1;
B246:
break;
}
namespace\__storeI64($l2, $l20);
goto B76;
B238:
namespace\__storeI64($l2, $l24);
if ((((namespace\__loadI328U((($l7 + $l25) & 0xFFFFFFFF))) !== 93))) { goto B76; }
namespace\f67(($l4 + 296) & 0xFFFFFFFF, $l1, $l23, $l24);
$l20 = (namespace\__loadI64($l4 + 296));
$l24 = (namespace\__loadI64($l4 + 304));
$l23 = (namespace\__loadI64($l4 + 312));
namespace\__storeI64($l2, $l21);
namespace\__storeI64($l4 + 1088, $l23);
namespace\__storeI64($l4 + 1080, $l24);
namespace\__storeI64($l4 + 1072, $l20);
namespace\f65(($l4 + 272) & 0xFFFFFFFF, ($l4 + 1072) & 0xFFFFFFFF);
$l20 = (namespace\__loadI64($l4 + 288));
namespace\__storeI64($l4 + 1376, $l20);
$l21 = (namespace\__loadI64($l4 + 280));
namespace\__storeI64($l4 + 1368, $l21);
namespace\__storeI32($l4 + 1364, (namespace\__loadI32($l4 + 276)));
$l6 = (namespace\__loadI32($l4 + 272));
namespace\__storeI32($l4 + 1360, $l6);
$l18 = (int)(($l20 < -6917529027641081856));
$l24 = ($l18) ? (((($l20 >> 56) & 255)) & 31) : $l21;
if ((($l24 === 0))) { goto B81; }
$l18 = ($l18) ? (($l4 + 1360) & 0xFFFFFFFF) : $l6;
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l24 !== $l20))) { goto B334; }
$l20 = $l24;
goto B331;
B334:
$l6 = (namespace\__loadI328U($l18));
if ((($l6 > 32))) { goto B340; }
if (((((namespace\__shru64(4294981120, $l6)) & 0xFFFFFFFF)) & 1)) { goto B331; }
B340:
$l26 = ($l6 + 4294967260) & 0xFFFFFFFF;
if ((($l26 > 25))) { goto B348; }
if ((((1 << ($l26 & 31)) & 0xFFFFFFFF) & 33554497)) { goto B331; }
B348:
$t86 = ($l6 + 4294967172) & 0xFFFFFFFF;
if ($t86 === 0) { goto B331; } elseif ($t86 === 1) { goto B355; } elseif ($t86 === 2) { goto B331; } else { goto B356; }
B356:
if ((($l6 === 94))) { goto B331; }
B355:
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
continue 1;
}
B331:
namespace\f67(($l4 + 248) & 0xFFFFFFFF, ($l4 + 1360) & 0xFFFFFFFF, 0, $l20);
$l21 = (namespace\__loadI64($l4 + 264));
namespace\__storeI64($l4 + 1464, $l21);
namespace\__storeI64($l4 + 1456, (namespace\__loadI64($l4 + 256)));
namespace\__storeI64($l4 + 1448, (namespace\__loadI64($l4 + 248)));
F284::run(($l4 + 224) & 0xFFFFFFFF, ($l4 + 1448) & 0xFFFFFFFF);
$l27 = (namespace\__loadI64($l4 + 240));
namespace\__storeI64($l4 + 1560, $l27);
namespace\__storeI64($l4 + 1552, (namespace\__loadI64($l4 + 232)));
namespace\__storeI64($l4 + 1544, (namespace\__loadI64($l4 + 224)));
if ((($l21 < 1))) { goto B384; }
namespace\f64(($l4 + 1448) & 0xFFFFFFFF);
B384:
$l21 = ((($l20 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN))) ? $l24 : $l20;
$t95 = namespace\__loadI32($l4 + 1360);
$l23 = (namespace\__loadI64($l4 + 1376));
$l22 = (($l23 < -6917529027641081856)) ? (($l4 + 1360) & 0xFFFFFFFF) : $t95;
$l6 = ($l22 + (($l20 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l21 === $l20))) { goto B396; }
$l18 = (namespace\__loadI328U($l6));
if ((($l18 > 32))) { goto B395; }
if (((((((namespace\__shru64(4294981120, $l18)) & 0xFFFFFFFF)) & 1) === 0))) { goto B395; }
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
continue 1;
}
B396:
if ((($l23 < 1))) { goto B412; }
namespace\f64(($l4 + 1360) & 0xFFFFFFFF);
B412:
namespace\__storeI64($l4 + 1064, (namespace\__loadI64($l4 + 1560)));
namespace\__storeI64($l4 + 1056, (namespace\__loadI64($l4 + 1552)));
namespace\__storeI64($l4 + 1048, (namespace\__loadI64($l4 + 1544)));
namespace\__storeI64($l4 + 1024, 0);
namespace\__storeI64($l4 + 1032, 0);
$l26 = 0;
namespace\__storeI32($l4 + 1040, 0);
$l22 = 1098293;
$l25 = 0;
goto B83;
B395:
$l21 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
$l26 = 1;
if ((($l18 === 61))) { goto B433; }
if ((!(($l21 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B444; }
if ((((namespace\__loadI328U((($l22 + (($l21 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 61))) { goto B442; }
$l26 = 2;
$t109 = ($l18 + 4294967172) & 0xFFFFFFFF;
if ($t109 === 0) { goto B437; } elseif ($t109 === 1) { goto B438; } elseif ($t109 === 2) { goto B436; } else { goto B443; }
B444:
if ((($l27 < 1))) { goto B454; }
namespace\f64(($l4 + 1544) & 0xFFFFFFFF);
$l23 = (namespace\__loadI64($l4 + 1376));
B454:
if ((($l23 >= 1))) { goto B441; }
goto B82;
B443:
if ((($l18 === 36))) { goto B440; }
if ((($l18 === 42))) { goto B439; }
if ((($l18 !== 94))) { goto B438; }
$l26 = 4;
goto B436;
B442:
if ((($l27 < 1))) { goto B474; }
namespace\f64(($l4 + 1544) & 0xFFFFFFFF);
$l23 = (namespace\__loadI64($l4 + 1376));
B474:
if ((($l23 < 1))) { goto B82; }
B441:
namespace\f64(($l4 + 1360) & 0xFFFFFFFF);
goto B82;
B440:
$l26 = 5;
goto B436;
B439:
$l26 = 6;
goto B436;
B438:
if ((($l27 < 1))) { goto B493; }
namespace\f64(($l4 + 1544) & 0xFFFFFFFF);
$l23 = (namespace\__loadI64($l4 + 1376));
B493:
$l6 = 1;
if ((($l23 < 1))) { goto B80; }
namespace\f64(($l4 + 1360) & 0xFFFFFFFF);
goto B80;
B437:
$l26 = 3;
B436:
$l21 = (\is_int($v64 = $l20 + 2) ? $v64 : namespace\__add64($l20, 2));
B433:
$l23 = ((($l21 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN))) ? $l24 : $l21;
$l6 = ($l22 + (($l21 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l23 === $l21))) { goto B85; }
$l18 = (namespace\__loadI328U($l6));
if ((($l18 > 32))) { goto B516; }
if (((((((namespace\__shru64(4294981120, $l18)) & 0xFFFFFFFF)) & 1) === 0))) { goto B516; }
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
continue 1;
B516:
break;
}
namespace\__storeI32($l12 + 16, 0);
namespace\__storeI64($l12 + 8, 0);
namespace\__storeI64($l12, 0);
if ((!(($l21 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B86; }
if ((($l18 === 39))) { goto B534; }
if ((($l18 !== 34))) { goto B86; }
B534:
namespace\__zero24($l4 + 1496);
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l25 = (int)(!(($l21 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)));
if (($l25)) { goto B544; }
$t130 = namespace\__loadI32($l4 + 1360);
$l22 = (((namespace\__loadI64($l4 + 1376)) < -6917529027641081856)) ? (($l4 + 1360) & 0xFFFFFFFF) : $t130;
$l6 = (namespace\__loadI328U((($l22 + (($l21 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l6 === $l18))) { goto B544; }
$l20 = (\is_int($v64 = $l21 + 1) ? $v64 : namespace\__add64($l21, 1));
if ((($l6 !== 92))) { goto B559; }
if (((($l20 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B558; }
B559:
namespace\f95(($l4 + 1496) & 0xFFFFFFFF, $l6);
$l21 = $l20;
continue 1;
B558:
$t136 = namespace\__loadI328U((($l22 + (($l20 & 0xFFFFFFFF))) & 0xFFFFFFFF));
namespace\f95(($l4 + 1496) & 0xFFFFFFFF, $t136);
$l21 = (\is_int($v64 = $l21 + 2) ? $v64 : namespace\__add64($l21, 2));
continue 1;
}
B544:
$l28 = (namespace\__loadI32($l4 + 1496));
$l20 = (namespace\__loadI64($l4 + 1504));
F706::run(($l4 + 200) & 0xFFFFFFFF, (($l20 === 0)) ? 1299584 : $l28, $l20);
$l23 = (namespace\__loadI64($l4 + 216));
$l20 = (namespace\__loadI64($l4 + 208));
$l6 = (namespace\__loadI32($l4 + 204));
$l22 = (namespace\__loadI32($l4 + 200));
if ((((namespace\__loadI64($l4 + 1512)) === 0))) { goto B588; }
namespace\f80($l28);
B588:
namespace\__storeI64($l4 + 1536, $l23);
namespace\__storeI64($l4 + 1528, $l20);
namespace\__storeI32($l4 + 1524, $l6);
namespace\__storeI32($l4 + 1520, $l22);
if (($l25)) { goto B84; }
$t146 = namespace\__loadI32($l4 + 1360);
$t148 = namespace\__loadI328U(((((((namespace\__loadI64($l4 + 1376)) < -6917529027641081856)) ? (($l4 + 1360) & 0xFFFFFFFF) : $t146) + (($l21 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l21 = namespace\__add64($l21, (((int)(($t148 === $l18)))));
goto B84;
B91:
$l6 = 1;
if (((($l18 & 1) === 0))) { goto B607; }
$t150 = namespace\__loadI32($l4 + 1144);
$t151 = namespace\__loadI64($l4 + 1152);
$t152 = namespace\__loadI64($l4 + 1160);
F2129::run($t150, $t151, $t152);
$t153 = namespace\__loadI32($l4 + 1168);
$t154 = namespace\__loadI64($l4 + 1176);
$t155 = namespace\__loadI64($l4 + 1184);
F2130::run($t153, $t154, $t155);
$t156 = namespace\__loadI32($l4 + 1192);
$t157 = namespace\__loadI64($l4 + 1200);
$t158 = namespace\__loadI64($l4 + 1208);
namespace\f315($t156, $t157, $t158);
$t159 = namespace\__loadI32($l4 + 1216);
$t160 = namespace\__loadI64($l4 + 1224);
$t161 = namespace\__loadI64($l4 + 1232);
namespace\f315($t159, $t160, $t161);
$l6 = 0;
if ((((namespace\__loadI64($l4 + 1256)) < 1))) { goto B75; }
namespace\f64(($l4 + 1240) & 0xFFFFFFFF);
goto B75;
B607:
namespace\__storeI64($l9 + 16, (namespace\__loadI64($l4 + 1256)));
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l4 + 1248)));
namespace\__storeI64($l9, (namespace\__loadI64($l4 + 1240)));
namespace\__storeI64($l0 + 32, (namespace\__loadI64($l4 + 1216)));
namespace\__storeI64($l0 + 40, (namespace\__loadI64($l4 + 1224)));
namespace\__storeI64($l0 + 48, (namespace\__loadI64($l4 + 1232)));
namespace\__storeI64($l0 + 56, (namespace\__loadI64($l4 + 1192)));
namespace\__storeI64($l0 + 64, (namespace\__loadI64($l4 + 1200)));
namespace\__storeI64($l0 + 72, (namespace\__loadI64($l4 + 1208)));
namespace\__storeI328($l0 + 128, $l19);
namespace\__storeI64($l0 + 96, (namespace\__loadI64($l4 + 1184)));
namespace\__storeI64($l0 + 88, (namespace\__loadI64($l4 + 1176)));
namespace\__storeI64($l0 + 80, (namespace\__loadI64($l4 + 1168)));
namespace\__storeI64($l0 + 120, (namespace\__loadI64($l4 + 1160)));
namespace\__storeI64($l0 + 112, (namespace\__loadI64($l4 + 1152)));
namespace\__storeI64($l0 + 104, (namespace\__loadI64($l4 + 1144)));
goto B75;
B90:
if ((($l6 !== 45))) { goto B88; }
B89:
F2128::run(($l4 + 32) & 0xFFFFFFFF, $l1, $l2);
$l20 = (namespace\__loadI64($l4 + 48));
namespace\__storeI64($l4 + 784, $l20);
$l21 = (namespace\__loadI64($l4 + 40));
namespace\__storeI64($l4 + 776, $l21);
namespace\__storeI64($l4 + 768, (namespace\__loadI64($l4 + 32)));
if (((((int)((((($l20 < -6917529027641081856)) ? (((($l20 >> 56) & 255)) & 31) : $l21) === 0))) === 0))) { goto B678; }
if ((($l20 < 1))) { goto B681; }
namespace\f64(($l4 + 768) & 0xFFFFFFFF);
B681:
$t185 = namespace\__loadI32($l4 + 1144);
$t186 = namespace\__loadI64($l4 + 1152);
$t187 = namespace\__loadI64($l4 + 1160);
F2129::run($t185, $t186, $t187);
$t188 = namespace\__loadI32($l4 + 1168);
$t189 = namespace\__loadI64($l4 + 1176);
$t190 = namespace\__loadI64($l4 + 1184);
F2130::run($t188, $t189, $t190);
$t191 = namespace\__loadI32($l4 + 1192);
$t192 = namespace\__loadI64($l4 + 1200);
$t193 = namespace\__loadI64($l4 + 1208);
namespace\f315($t191, $t192, $t193);
$t194 = namespace\__loadI32($l4 + 1216);
$t195 = namespace\__loadI64($l4 + 1224);
$t196 = namespace\__loadI64($l4 + 1232);
namespace\f315($t194, $t195, $t196);
$l6 = 0;
if ((((namespace\__loadI64($l4 + 1256)) < 1))) { goto B75; }
namespace\f64(($l4 + 1240) & 0xFFFFFFFF);
goto B75;
B678:
F284::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 768) & 0xFFFFFFFF);
$l21 = (namespace\__loadI64($l4 + 24));
$l24 = (namespace\__loadI64($l4 + 16));
$l6 = (namespace\__loadI32($l4 + 12));
$l18 = (namespace\__loadI32($l4 + 8));
if ((($l20 < 1))) { goto B718; }
namespace\f64(($l4 + 768) & 0xFFFFFFFF);
B718:
if ((((namespace\__loadI64($l4 + 1256)) < 1))) { goto B723; }
namespace\f64(($l4 + 1240) & 0xFFFFFFFF);
B723:
namespace\__storeI64($l4 + 1256, $l21);
namespace\__storeI64($l4 + 1248, $l24);
namespace\__storeI32($l4 + 1244, $l6);
namespace\__storeI32($l4 + 1240, $l18);
$l18 = 0;
continue 1;
B88:
$t206 = namespace\__loadI32($l4 + 1144);
$t207 = namespace\__loadI64($l4 + 1152);
$t208 = namespace\__loadI64($l4 + 1160);
F2129::run($t206, $t207, $t208);
$t209 = namespace\__loadI32($l4 + 1168);
$t210 = namespace\__loadI64($l4 + 1176);
$t211 = namespace\__loadI64($l4 + 1184);
F2130::run($t209, $t210, $t211);
$t212 = namespace\__loadI32($l4 + 1192);
$t213 = namespace\__loadI64($l4 + 1200);
$t214 = namespace\__loadI64($l4 + 1208);
namespace\f315($t212, $t213, $t214);
$t215 = namespace\__loadI32($l4 + 1216);
$t216 = namespace\__loadI64($l4 + 1224);
$t217 = namespace\__loadI64($l4 + 1232);
namespace\f315($t215, $t216, $t217);
$l6 = 0;
if ((((namespace\__loadI64($l4 + 1256)) < 1))) { goto B75; }
namespace\f64(($l4 + 1240) & 0xFFFFFFFF);
goto B75;
B87:
$l21 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
namespace\__storeI64($l2, $l21);
$l28 = 0;
if ((!(($l21 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B762; }
if ((((namespace\__loadI328U((($l7 + (($l21 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 58))) { goto B762; }
namespace\__storeI64($l2, (\is_int($v64 = $l20 + 2) ? $v64 : namespace\__add64($l20, 2)));
$l28 = 1;
B762:
F2128::run(($l4 + 664) & 0xFFFFFFFF, $l1, $l2);
$l20 = (namespace\__loadI64($l4 + 680));
namespace\__storeI64($l4 + 760, $l20);
namespace\__storeI64($l4 + 752, (namespace\__loadI64($l4 + 672)));
namespace\__storeI64($l4 + 744, (namespace\__loadI64($l4 + 664)));
F284::run(($l4 + 640) & 0xFFFFFFFF, ($l4 + 744) & 0xFFFFFFFF);
$l24 = (namespace\__loadI64($l4 + 656));
$l21 = (namespace\__loadI64($l4 + 648));
$l6 = (namespace\__loadI32($l4 + 644));
$l18 = (namespace\__loadI32($l4 + 640));
if ((($l20 < 1))) { goto B788; }
namespace\f64(($l4 + 744) & 0xFFFFFFFF);
B788:
namespace\__storeI64($l16, 0);
namespace\__storeI64($l16 + 8, 0);
namespace\__storeI32($l16 + 16, 0);
namespace\__storeI64($l4 + 1008, $l24);
namespace\__storeI64($l4 + 1000, $l21);
namespace\__storeI32($l4 + 996, $l6);
namespace\__storeI32($l4 + 992, $l18);
namespace\__storeI32($l4 + 968, 1098293);
$l18 = 1;
$l20 = (namespace\__loadI64($l2));
if ((!(($l20 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B832; }
if ((((namespace\__loadI328U((($l7 + (($l20 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 40))) { goto B832; }
$l29 = 1;
$l30 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
$l21 = $l30;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l26 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l23 = $l21;
$l6 = ($l7 + (($l23 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l20 = $l23;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l22 = (int)(!(($l20 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)));
if ((($l22 === 0))) { goto B856; }
$l23 = $l20;
goto B846;
B856:
$l18 = (namespace\__loadI328U($l6));
$l25 = $l26 & 255;
if ((($l25 === 0))) { goto B853; }
$l21 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
if ((($l18 !== 92))) { goto B869; }
if ((!(($l21 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B869; }
$l6 = ($l6 + 2) & 0xFFFFFFFF;
$l20 = (\is_int($v64 = $l20 + 2) ? $v64 : namespace\__add64($l20, 2));
continue 1;
B869:
break;
}
$l26 = (($l18 === $l25)) ? 0 : $l26;
continue 1;
B853:
$l21 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
if ((($l18 !== 92))) { goto B884; }
if ((!(($l21 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B884; }
$l21 = (\is_int($v64 = $l23 + 2) ? $v64 : namespace\__add64($l23, 2));
continue 2;
B884:
$l26 = $l18;
$t242 = ($l18 + 4294967262) & 0xFFFFFFFF;
if ($t242 === 0) { continue 1; } elseif ($t242 === 1) { continue 2; } elseif ($t242 === 2) { continue 2; } elseif ($t242 === 3) { continue 2; } elseif ($t242 === 4) { continue 2; } elseif ($t242 === 5) { continue 1; } elseif ($t242 === 6) { goto B893; } elseif ($t242 === 7) { goto B847; } else { continue 2; }
B893:
break;
}
$l6 = ($l29 + 1) & 0xFFFFFFFF;
if (((($l6 >= 0x80000000 ? $l6 - 0x100000000 : $l6) < ($l29 >= 0x80000000 ? $l29 - 0x100000000 : $l29)))) { goto B831; }
$l29 = $l6;
continue 1;
B847:
$l29 = ($l29 + 4294967295) & 0xFFFFFFFF;
if (($l29)) { continue 1; }
B846:
break;
}
namespace\__storeI64($l2, $l23);
namespace\f67(($l4 + 616) & 0xFFFFFFFF, $l1, $l30, $l23);
$l20 = (namespace\__loadI64($l4 + 632));
$l21 = (namespace\__loadI64($l4 + 624));
$l6 = (namespace\__loadI32($l4 + 620));
$l18 = (namespace\__loadI32($l4 + 616));
if ((((namespace\__loadI64($l4 + 984)) < 1))) { goto B921; }
namespace\f64(($l4 + 968) & 0xFFFFFFFF);
B921:
namespace\__storeI64($l4 + 984, $l20);
namespace\__storeI64($l4 + 976, $l21);
namespace\__storeI32($l4 + 972, $l6);
namespace\__storeI32($l4 + 968, $l18);
$l18 = 0;
if (($l22)) { goto B832; }
if ((((namespace\__loadI328U((($l7 + (($l23 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 41))) { goto B832; }
namespace\__storeI64($l2, (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1)));
B832:
$l6 = (namespace\f63(1226872, ($l4 + 992) & 0xFFFFFFFF));
if (((($l6 >= 0x80000000 ? $l6 - 0x100000000 : $l6) < namespace\__s32(0)))) { goto B939; }
if ((((namespace\__loadI64($l4 + 984)) < 1))) { goto B944; }
namespace\f64(($l4 + 968) & 0xFFFFFFFF);
B944:
if ((($l24 < 1))) { goto B950; }
namespace\f64(($l4 + 992) & 0xFFFFFFFF);
B950:
$l19 = 1;
$l18 = 0;
$t259 = $l6;
if ($t259 === 0) { continue 1; } elseif ($t259 === 1) { goto B962; } elseif ($t259 === 2) { goto B961; } elseif ($t259 === 3) { goto B960; } elseif ($t259 === 4) { goto B959; } elseif ($t259 === 5) { goto B958; } else { goto B957; }
B962:
$l19 = 2;
continue 1;
B961:
$l19 = 3;
continue 1;
B960:
$l19 = 4;
continue 1;
B959:
$l19 = 5;
continue 1;
B958:
$l19 = 6;
continue 1;
B957:
$l19 = 7;
continue 1;
B939:
if (($l28)) { goto B802; }
$t262 = (namespace\f63(1226848, ($l4 + 992) & 0xFFFFFFFF));
if ($t262 === 0) { goto B1014; } elseif ($t262 === 1) { goto B1013; } elseif ($t262 === 2) { goto B1012; } elseif ($t262 === 3) { goto B1011; } elseif ($t262 === 4) { goto B1010; } elseif ($t262 === 5) { goto B1009; } elseif ($t262 === 6) { goto B1008; } elseif ($t262 === 7) { goto B1007; } elseif ($t262 === 8) { goto B1006; } elseif ($t262 === 9) { goto B1004; } elseif ($t262 === 10) { goto B1005; } elseif ($t262 === 11) { goto B1003; } elseif ($t262 === 12) { goto B1002; } elseif ($t262 === 13) { goto B1001; } elseif ($t262 === 14) { goto B1000; } elseif ($t262 === 15) { goto B999; } elseif ($t262 === 16) { goto B998; } elseif ($t262 === 17) { goto B997; } elseif ($t262 === 18) { goto B996; } elseif ($t262 === 19) { goto B995; } elseif ($t262 === 20) { goto B994; } elseif ($t262 === 21) { goto B993; } elseif ($t262 === 22) { goto B992; } elseif ($t262 === 23) { goto B991; } elseif ($t262 === 24) { goto B990; } elseif ($t262 === 25) { goto B989; } elseif ($t262 === 26) { goto B988; } elseif ($t262 === 27) { goto B987; } else { goto B986; }
B1014:
if ((((namespace\__loadI64($l4 + 984)) < 1))) { goto B1019; }
namespace\f64(($l4 + 968) & 0xFFFFFFFF);
B1019:
if ((($l24 < 1))) { goto B1025; }
namespace\f64(($l4 + 992) & 0xFFFFFFFF);
B1025:
namespace\__storeI328($l4 + 792, 0);
goto B803;
B1013:
if ((((namespace\__loadI64($l4 + 984)) < 1))) { goto B1033; }
namespace\f64(($l4 + 968) & 0xFFFFFFFF);
B1033:
if ((($l24 < 1))) { goto B1039; }
namespace\f64(($l4 + 992) & 0xFFFFFFFF);
B1039:
namespace\__storeI328($l4 + 792, 1);
goto B803;
B1012:
if ((((namespace\__loadI64($l4 + 984)) < 1))) { goto B1047; }
namespace\f64(($l4 + 968) & 0xFFFFFFFF);
B1047:
if ((($l24 < 1))) { goto B1053; }
namespace\f64(($l4 + 992) & 0xFFFFFFFF);
B1053:
namespace\__storeI328($l4 + 792, 2);
goto B803;
B1011:
if ((((namespace\__loadI64($l4 + 984)) < 1))) { goto B1061; }
namespace\f64(($l4 + 968) & 0xFFFFFFFF);
B1061:
if ((($l24 < 1))) { goto B1067; }
namespace\f64(($l4 + 992) & 0xFFFFFFFF);
B1067:
namespace\__storeI328($l4 + 792, 3);
goto B803;
B1010:
if ((((namespace\__loadI64($l4 + 984)) < 1))) { goto B1075; }
namespace\f64(($l4 + 968) & 0xFFFFFFFF);
B1075:
if ((($l24 < 1))) { goto B1081; }
namespace\f64(($l4 + 992) & 0xFFFFFFFF);
B1081:
namespace\__storeI328($l4 + 792, 4);
goto B803;
B1009:
if ((((namespace\__loadI64($l4 + 984)) < 1))) { goto B1089; }
namespace\f64(($l4 + 968) & 0xFFFFFFFF);
B1089:
if ((($l24 < 1))) { goto B1095; }
namespace\f64(($l4 + 992) & 0xFFFFFFFF);
B1095:
namespace\__storeI328($l4 + 792, 5);
goto B803;
B1008:
if ((((namespace\__loadI64($l4 + 984)) < 1))) { goto B1103; }
namespace\f64(($l4 + 968) & 0xFFFFFFFF);
B1103:
if ((($l24 < 1))) { goto B1109; }
namespace\f64(($l4 + 992) & 0xFFFFFFFF);
B1109:
namespace\__storeI328($l4 + 792, 10);
goto B803;
B1007:
if ((((namespace\__loadI64($l4 + 984)) < 1))) { goto B1117; }
namespace\f64(($l4 + 968) & 0xFFFFFFFF);
B1117:
if ((($l24 < 1))) { goto B1123; }
namespace\f64(($l4 + 992) & 0xFFFFFFFF);
B1123:
namespace\__storeI328($l4 + 792, 11);
goto B803;
B1006:
if ((((namespace\__loadI64($l4 + 984)) < 1))) { goto B1131; }
namespace\f64(($l4 + 968) & 0xFFFFFFFF);
B1131:
if ((($l24 >= 1))) { goto B805; }
goto B804;
B1005:
if ((((namespace\__loadI64($l4 + 984)) < 1))) { goto B1141; }
namespace\f64(($l4 + 968) & 0xFFFFFFFF);
B1141:
if ((($l24 >= 1))) { goto B805; }
goto B804;
B1004:
if ((((namespace\__loadI64($l4 + 984)) < 1))) { goto B1151; }
namespace\f64(($l4 + 968) & 0xFFFFFFFF);
B1151:
if ((($l24 < 1))) { goto B1157; }
namespace\f64(($l4 + 992) & 0xFFFFFFFF);
B1157:
namespace\__storeI328($l4 + 792, 26);
goto B803;
B1003:
if ((($l24 < 1))) { goto B1165; }
namespace\f64(($l4 + 992) & 0xFFFFFFFF);
B1165:
F2131::run(($l4 + 928) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF, $l3);
if ((((namespace\__loadI64($l4 + 984)) >= 1))) { goto B807; }
goto B806;
B1002:
if ((($l24 < 1))) { goto B1176; }
namespace\f64(($l4 + 992) & 0xFFFFFFFF);
B1176:
F2131::run(($l4 + 888) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF, $l3);
if ((((namespace\__loadI64($l4 + 984)) >= 1))) { goto B809; }
goto B808;
B1001:
if ((($l24 < 1))) { goto B1187; }
namespace\f64(($l4 + 992) & 0xFFFFFFFF);
B1187:
F2132::run(($l4 + 320) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF);
$l21 = (namespace\__loadI64($l4 + 328));
$l20 = (namespace\__loadI64($l4 + 320));
if ((((namespace\__loadI64($l4 + 984)) >= 1))) { goto B811; }
goto B810;
B1000:
if ((($l24 < 1))) { goto B1202; }
namespace\f64(($l4 + 992) & 0xFFFFFFFF);
B1202:
F2132::run(($l4 + 336) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF);
$l21 = (namespace\__loadI64($l4 + 344));
$l20 = (namespace\__loadI64($l4 + 336));
if ((((namespace\__loadI64($l4 + 984)) >= 1))) { goto B813; }
goto B812;
B999:
if ((((namespace\__loadI64($l4 + 984)) < 1))) { goto B1217; }
namespace\f64(($l4 + 968) & 0xFFFFFFFF);
B1217:
if ((($l24 < 1))) { goto B1223; }
namespace\f64(($l4 + 992) & 0xFFFFFFFF);
B1223:
namespace\__storeI328($l4 + 792, 13);
goto B803;
B998:
if ((((namespace\__loadI64($l4 + 984)) < 1))) { goto B1231; }
namespace\f64(($l4 + 968) & 0xFFFFFFFF);
B1231:
if ((($l24 < 1))) { goto B1237; }
namespace\f64(($l4 + 992) & 0xFFFFFFFF);
B1237:
namespace\__storeI328($l4 + 792, 14);
goto B803;
B997:
if ((((namespace\__loadI64($l4 + 984)) < 1))) { goto B1245; }
namespace\f64(($l4 + 968) & 0xFFFFFFFF);
B1245:
if ((($l24 < 1))) { goto B1251; }
namespace\f64(($l4 + 992) & 0xFFFFFFFF);
B1251:
namespace\__storeI328($l4 + 792, 15);
goto B803;
B996:
if ((($l24 < 1))) { goto B1259; }
namespace\f64(($l4 + 992) & 0xFFFFFFFF);
B1259:
F1838::run(($l4 + 400) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF);
$l21 = (namespace\__loadI64($l4 + 416));
$l20 = (namespace\__loadI64($l4 + 408));
$l18 = (namespace\__loadI32($l4 + 404));
$l6 = (namespace\__loadI32($l4 + 400));
if ((((namespace\__loadI64($l4 + 984)) >= 1))) { goto B815; }
goto B814;
B995:
if ((($l24 < 1))) { goto B1278; }
namespace\f64(($l4 + 992) & 0xFFFFFFFF);
B1278:
F2133::run(($l4 + 856) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF, $l3);
if ((((namespace\__loadI64($l4 + 984)) >= 1))) { goto B817; }
goto B816;
B994:
if ((($l24 < 1))) { goto B1289; }
namespace\f64(($l4 + 992) & 0xFFFFFFFF);
B1289:
F2134::run($l17, ($l4 + 968) & 0xFFFFFFFF, $l3);
if ((((namespace\__loadI64($l4 + 984)) >= 1))) { goto B819; }
goto B818;
B993:
if ((($l24 < 1))) { goto B1300; }
namespace\f64(($l4 + 992) & 0xFFFFFFFF);
B1300:
F2134::run($l17, ($l4 + 968) & 0xFFFFFFFF, $l3);
if ((((namespace\__loadI64($l4 + 984)) >= 1))) { goto B821; }
goto B820;
B992:
if ((($l24 < 1))) { goto B1311; }
namespace\f64(($l4 + 992) & 0xFFFFFFFF);
B1311:
$l22 = 1;
if ((($l3 > 15))) { goto B828; }
namespace\f65(($l4 + 592) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF);
$l20 = (namespace\__loadI64($l4 + 608));
namespace\__storeI64($l4 + 1560, $l20);
$l21 = (namespace\__loadI64($l4 + 600));
namespace\__storeI64($l4 + 1552, $l21);
namespace\__storeI64($l4 + 1544, (namespace\__loadI64($l4 + 592)));
if (((((($l20 < -6917529027641081856)) ? (((($l20 >> 56) & 255)) & 31) : $l21) !== 0))) { goto B1328; }
if ((($l20 < 1))) { goto B828; }
namespace\f64(($l4 + 1544) & 0xFFFFFFFF);
goto B828;
B1328:
F1062::run(($l4 + 1520) & 0xFFFFFFFF, ($l4 + 1544) & 0xFFFFFFFF, 44);
if ((((namespace\__loadI64($l4 + 1560)) < 1))) { goto B1337; }
namespace\f64(($l4 + 1544) & 0xFFFFFFFF);
B1337:
$l27 = 0;
$l31 = (namespace\__loadI64($l4 + 1528));
if ((($l31 !== 0))) { goto B1344; }
$t348 = namespace\__loadI32($l4 + 1520);
$t349 = namespace\__loadI64($l4 + 1536);
namespace\f315($t348, 0, $t349);
goto B828;
B1344:
namespace\__zero24($l4 + 1496);
$l32 = (namespace\__loadI64($l4 + 1536));
$l24 = $l31;
$l25 = (namespace\__loadI32($l4 + 1520));
$l6 = $l25;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l24 === 0))) { goto B830; }
namespace\f65(($l4 + 568) & 0xFFFFFFFF, $l6);
$l20 = (namespace\__loadI64($l4 + 584));
namespace\__storeI64($l4 + 1488, $l20);
$l21 = (namespace\__loadI64($l4 + 576));
namespace\__storeI64($l4 + 1480, $l21);
namespace\__storeI64($l4 + 1472, (namespace\__loadI64($l4 + 568)));
$l30 = ((($l20 >> 56) & 255)) & 31;
if (((((int)((((($l20 < -6917529027641081856)) ? $l30 : $l21) === 0))) === 0))) { goto B1377; }
if ((($l20 < 1))) { goto B1381; }
namespace\f64(($l4 + 1472) & 0xFFFFFFFF);
B1381:
namespace\f315($l25, $l31, $l32);
$t358 = namespace\__loadI32($l4 + 1496);
$t359 = namespace\__loadI64($l4 + 1512);
F2135::run($t358, $l27, $t359);
goto B828;
B1377:
$l23 = (namespace\__loadI64($l4 + 1488));
namespace\__storeI64($l4 + 1280, $l23);
namespace\__storeI64($l4 + 1272, (namespace\__loadI64($l4 + 1480)));
namespace\__storeI64($l4 + 1264, (namespace\__loadI64($l4 + 1472)));
if ((($l23 > 0))) { goto B1400; }
if ((($l23 !== -5764607523034234880))) { goto B1399; }
B1400:
namespace\f115(($l4 + 1264) & 0xFFFFFFFF);
$l20 = (namespace\__loadI64($l4 + 1488));
$l30 = ((($l20 >> 56) & 255)) & 31;
$l21 = (namespace\__loadI64($l4 + 1480));
B1399:
namespace\__storeI64($l4 + 1464, (namespace\__loadI64($l4 + 1280)));
namespace\__storeI64($l4 + 1456, (namespace\__loadI64($l4 + 1272)));
namespace\__storeI64($l4 + 1448, (namespace\__loadI64($l4 + 1264)));
$l18 = (int)(($l20 < -6917529027641081856));
$l21 = ($l18) ? $l30 : $l21;
if ((($l21 === 0))) { goto B829; }
$t371 = namespace\__loadI32($l4 + 1472);
$l18 = (namespace\__loadI328U((($l18) ? (($l4 + 1472) & 0xFFFFFFFF) : $t371)));
if ((($l18 === 43))) { goto B1426; }
if ((($l18 === 126))) { goto B1425; }
if ((($l18 !== 62))) { goto B1424; }
namespace\f67(($l4 + 448) & 0xFFFFFFFF, ($l4 + 1472) & 0xFFFFFFFF, 1, $l21);
$l20 = (namespace\__loadI64($l4 + 464));
$l21 = (namespace\__loadI64($l4 + 456));
$l18 = (namespace\__loadI32($l4 + 452));
$l26 = (namespace\__loadI32($l4 + 448));
if ((((namespace\__loadI64($l4 + 1488)) < 1))) { goto B1445; }
namespace\f64(($l4 + 1472) & 0xFFFFFFFF);
B1445:
namespace\__storeI64($l4 + 1352, $l20);
namespace\__storeI64($l4 + 1344, $l21);
namespace\__storeI32($l4 + 1340, $l18);
namespace\__storeI32($l4 + 1336, $l26);
namespace\f65(($l4 + 424) & 0xFFFFFFFF, ($l4 + 1336) & 0xFFFFFFFF);
$l20 = (namespace\__loadI64($l4 + 440));
$l21 = (namespace\__loadI64($l4 + 432));
$l18 = (namespace\__loadI32($l4 + 428));
$l26 = (namespace\__loadI32($l4 + 424));
if ((((namespace\__loadI64($l4 + 1352)) < 1))) { goto B1464; }
namespace\f64(($l4 + 1336) & 0xFFFFFFFF);
B1464:
if ((((namespace\__loadI64($l4 + 1464)) < 1))) { goto B1470; }
namespace\f64(($l4 + 1448) & 0xFFFFFFFF);
B1470:
namespace\__storeI64($l4 + 1464, $l20);
namespace\__storeI64($l4 + 1456, $l21);
namespace\__storeI32($l4 + 1452, $l18);
namespace\__storeI32($l4 + 1448, $l26);
$l18 = 1;
goto B1423;
B1426:
namespace\f67(($l4 + 496) & 0xFFFFFFFF, ($l4 + 1472) & 0xFFFFFFFF, 1, $l21);
$l20 = (namespace\__loadI64($l4 + 512));
$l21 = (namespace\__loadI64($l4 + 504));
$l18 = (namespace\__loadI32($l4 + 500));
$l26 = (namespace\__loadI32($l4 + 496));
if ((((namespace\__loadI64($l4 + 1488)) < 1))) { goto B1492; }
namespace\f64(($l4 + 1472) & 0xFFFFFFFF);
B1492:
namespace\__storeI64($l4 + 1328, $l20);
namespace\__storeI64($l4 + 1320, $l21);
namespace\__storeI32($l4 + 1316, $l18);
namespace\__storeI32($l4 + 1312, $l26);
namespace\f65(($l4 + 472) & 0xFFFFFFFF, ($l4 + 1312) & 0xFFFFFFFF);
$l20 = (namespace\__loadI64($l4 + 488));
$l21 = (namespace\__loadI64($l4 + 480));
$l18 = (namespace\__loadI32($l4 + 476));
$l26 = (namespace\__loadI32($l4 + 472));
if ((((namespace\__loadI64($l4 + 1328)) < 1))) { goto B1511; }
namespace\f64(($l4 + 1312) & 0xFFFFFFFF);
B1511:
if ((((namespace\__loadI64($l4 + 1464)) < 1))) { goto B1517; }
namespace\f64(($l4 + 1448) & 0xFFFFFFFF);
B1517:
namespace\__storeI64($l4 + 1464, $l20);
namespace\__storeI64($l4 + 1456, $l21);
namespace\__storeI32($l4 + 1452, $l18);
namespace\__storeI32($l4 + 1448, $l26);
$l18 = 2;
goto B1423;
B1425:
namespace\f67(($l4 + 544) & 0xFFFFFFFF, ($l4 + 1472) & 0xFFFFFFFF, 1, $l21);
$l20 = (namespace\__loadI64($l4 + 560));
$l21 = (namespace\__loadI64($l4 + 552));
$l18 = (namespace\__loadI32($l4 + 548));
$l26 = (namespace\__loadI32($l4 + 544));
if ((((namespace\__loadI64($l4 + 1488)) < 1))) { goto B1539; }
namespace\f64(($l4 + 1472) & 0xFFFFFFFF);
B1539:
namespace\__storeI64($l4 + 1304, $l20);
namespace\__storeI64($l4 + 1296, $l21);
namespace\__storeI32($l4 + 1292, $l18);
namespace\__storeI32($l4 + 1288, $l26);
namespace\f65(($l4 + 520) & 0xFFFFFFFF, ($l4 + 1288) & 0xFFFFFFFF);
$l20 = (namespace\__loadI64($l4 + 536));
$l21 = (namespace\__loadI64($l4 + 528));
$l18 = (namespace\__loadI32($l4 + 524));
$l26 = (namespace\__loadI32($l4 + 520));
if ((((namespace\__loadI64($l4 + 1304)) < 1))) { goto B1558; }
namespace\f64(($l4 + 1288) & 0xFFFFFFFF);
B1558:
if ((((namespace\__loadI64($l4 + 1464)) < 1))) { goto B1564; }
namespace\f64(($l4 + 1448) & 0xFFFFFFFF);
B1564:
namespace\__storeI64($l4 + 1464, $l20);
namespace\__storeI64($l4 + 1456, $l21);
namespace\__storeI32($l4 + 1452, $l18);
namespace\__storeI32($l4 + 1448, $l26);
$l18 = 3;
goto B1423;
B1424:
$l18 = 0;
if ((($l20 < 1))) { goto B1423; }
namespace\f64(($l4 + 1472) & 0xFFFFFFFF);
B1423:
F2121::run(($l4 + 1360) & 0xFFFFFFFF, ($l4 + 1448) & 0xFFFFFFFF, $l8);
if ((((namespace\__loadI64($l4 + 1464)) < 1))) { goto B1583; }
namespace\f64(($l4 + 1448) & 0xFFFFFFFF);
B1583:
if ((((namespace\__loadI328U($l4 + 1360)) === 0))) { goto B1363; }
if (((namespace\__loadI328U($l4 + 1444)))) { goto B1592; }
if (((((F2136::run($l11, 0)) & 1) === 0))) { goto B1596; }
F2137::run($l11);
namespace\f315($l25, $l31, $l32);
$t427 = namespace\__loadI32($l4 + 1496);
$t428 = namespace\__loadI64($l4 + 1512);
F2135::run($t427, $l27, $t428);
$l22 = 1;
goto B828;
B1596:
$l26 = (namespace\f249(($l4 + 1496) & 0xFFFFFFFF, 88, 2896454617));
namespace\__copy($__bloodpdfEngineM, $l26, $l11, 80);
namespace\__storeI328($l26 + 80, $l18);
$t430 = namespace\__loadI64($l4 + 1504);
$l27 = (\is_int($v64 = $t430 + 1) ? $v64 : namespace\__add64($t430, 1));
namespace\__storeI64($l4 + 1504, $l27);
$l24 = (\is_int($v64 = $l24 + -1) ? $v64 : namespace\__add64($l24, -1));
$l6 = ($l6 + 24) & 0xFFFFFFFF;
continue 1;
B1592:
break;
}
F2137::run($l11);
namespace\f315($l25, $l31, $l32);
$t431 = namespace\__loadI32($l4 + 1496);
$t432 = namespace\__loadI64($l4 + 1512);
F2135::run($t431, $l27, $t432);
goto B828;
B1363:
namespace\f315($l25, $l31, $l32);
$t433 = namespace\__loadI32($l4 + 1496);
$t434 = namespace\__loadI64($l4 + 1512);
F2135::run($t433, $l27, $t434);
goto B828;
B991:
if ((((namespace\__loadI64($l4 + 984)) < 1))) { goto B1634; }
namespace\f64(($l4 + 968) & 0xFFFFFFFF);
B1634:
if ((($l24 < 1))) { goto B1640; }
namespace\f64(($l4 + 992) & 0xFFFFFFFF);
B1640:
namespace\__storeI328($l4 + 792, 16);
goto B803;
B990:
if ((((namespace\__loadI64($l4 + 984)) < 1))) { goto B1648; }
namespace\f64(($l4 + 968) & 0xFFFFFFFF);
B1648:
if ((($l24 < 1))) { goto B1654; }
namespace\f64(($l4 + 992) & 0xFFFFFFFF);
B1654:
namespace\__storeI328($l4 + 792, 17);
goto B803;
B989:
if ((((namespace\__loadI64($l4 + 984)) < 1))) { goto B1662; }
namespace\f64(($l4 + 968) & 0xFFFFFFFF);
B1662:
if ((($l24 < 1))) { goto B1668; }
namespace\f64(($l4 + 992) & 0xFFFFFFFF);
B1668:
namespace\__storeI328($l4 + 792, 18);
goto B803;
B988:
if ((((namespace\__loadI64($l4 + 984)) < 1))) { goto B1676; }
namespace\f64(($l4 + 968) & 0xFFFFFFFF);
B1676:
if ((($l24 < 1))) { goto B1682; }
namespace\f64(($l4 + 992) & 0xFFFFFFFF);
B1682:
namespace\__storeI328($l4 + 792, 19);
goto B803;
B987:
if ((((namespace\__loadI64($l4 + 984)) < 1))) { goto B1690; }
namespace\f64(($l4 + 968) & 0xFFFFFFFF);
B1690:
if ((($l24 < 1))) { goto B1696; }
namespace\f64(($l4 + 992) & 0xFFFFFFFF);
B1696:
namespace\__storeI328($l4 + 792, 20);
goto B803;
B986:
if ((((namespace\__loadI64($l4 + 984)) < 1))) { goto B1704; }
namespace\f64(($l4 + 968) & 0xFFFFFFFF);
B1704:
if (($l18)) { goto B826; }
goto B827;
B831:
namespace\__storeI64($l2, $l23);
namespace\f45(1530802262, 416);
namespace\__trap();
B830:
namespace\f315($l25, $l31, $l32);
namespace\__storeI64($l4 + 848, (namespace\__loadI64($l4 + 1512)));
namespace\__storeI64($l4 + 840, (namespace\__loadI64($l4 + 1504)));
namespace\__storeI64($l4 + 832, (namespace\__loadI64($l4 + 1496)));
$l22 = 0;
goto B828;
B829:
namespace\f48(1448227308, 50);
namespace\__trap();
B828:
if ((((namespace\__loadI64($l4 + 984)) >= 1))) { goto B823; }
goto B822;
B827:
if ((($l24 < 1))) { goto B1736; }
namespace\f64(($l4 + 992) & 0xFFFFFFFF);
B1736:
$t459 = namespace\__loadI32($l4 + 1144);
$t460 = namespace\__loadI64($l4 + 1152);
$t461 = namespace\__loadI64($l4 + 1160);
F2129::run($t459, $t460, $t461);
$t462 = namespace\__loadI32($l4 + 1168);
$t463 = namespace\__loadI64($l4 + 1176);
$t464 = namespace\__loadI64($l4 + 1184);
F2130::run($t462, $t463, $t464);
$t465 = namespace\__loadI32($l4 + 1192);
$t466 = namespace\__loadI64($l4 + 1200);
$t467 = namespace\__loadI64($l4 + 1208);
namespace\f315($t465, $t466, $t467);
$t468 = namespace\__loadI32($l4 + 1216);
$t469 = namespace\__loadI64($l4 + 1224);
$t470 = namespace\__loadI64($l4 + 1232);
namespace\f315($t468, $t469, $t470);
if ((((namespace\__loadI64($l4 + 1256)) >= 1))) { goto B825; }
goto B824;
B826:
$l6 = (namespace\f341(1226800, ($l4 + 992) & 0xFFFFFFFF));
if ((($l24 < 1))) { goto B1764; }
namespace\f64(($l4 + 992) & 0xFFFFFFFF);
B1764:
if (((($l6 & 1) === 0))) { goto B1769; }
namespace\__storeI328($l4 + 792, 26);
goto B803;
B1769:
$t476 = namespace\__loadI32($l4 + 1144);
$t477 = namespace\__loadI64($l4 + 1152);
$t478 = namespace\__loadI64($l4 + 1160);
F2129::run($t476, $t477, $t478);
$t479 = namespace\__loadI32($l4 + 1168);
$t480 = namespace\__loadI64($l4 + 1176);
$t481 = namespace\__loadI64($l4 + 1184);
F2130::run($t479, $t480, $t481);
$t482 = namespace\__loadI32($l4 + 1192);
$t483 = namespace\__loadI64($l4 + 1200);
$t484 = namespace\__loadI64($l4 + 1208);
namespace\f315($t482, $t483, $t484);
$t485 = namespace\__loadI32($l4 + 1216);
$t486 = namespace\__loadI64($l4 + 1224);
$t487 = namespace\__loadI64($l4 + 1232);
namespace\f315($t485, $t486, $t487);
if ((((namespace\__loadI64($l4 + 1256)) < 1))) { goto B824; }
B825:
namespace\f64(($l4 + 1240) & 0xFFFFFFFF);
B824:
$l6 = 0;
goto B75;
B823:
namespace\f64(($l4 + 968) & 0xFFFFFFFF);
B822:
if (($l22)) { goto B1802; }
namespace\__storeI64($l17 + 16, (namespace\__loadI64($l4 + 848)));
namespace\__storeI64($l17 + 8, (namespace\__loadI64($l4 + 840)));
namespace\__storeI64($l17, (namespace\__loadI64($l4 + 832)));
namespace\__storeI328($l4 + 792, 25);
goto B803;
B1802:
$t494 = namespace\__loadI32($l4 + 1144);
$t495 = namespace\__loadI64($l4 + 1152);
$t496 = namespace\__loadI64($l4 + 1160);
F2129::run($t494, $t495, $t496);
$t497 = namespace\__loadI32($l4 + 1168);
$t498 = namespace\__loadI64($l4 + 1176);
$t499 = namespace\__loadI64($l4 + 1184);
F2130::run($t497, $t498, $t499);
$t500 = namespace\__loadI32($l4 + 1192);
$t501 = namespace\__loadI64($l4 + 1200);
$t502 = namespace\__loadI64($l4 + 1208);
namespace\f315($t500, $t501, $t502);
$t503 = namespace\__loadI32($l4 + 1216);
$t504 = namespace\__loadI64($l4 + 1224);
$t505 = namespace\__loadI64($l4 + 1232);
namespace\f315($t503, $t504, $t505);
$l6 = 0;
if ((((namespace\__loadI64($l4 + 1256)) < 1))) { goto B75; }
namespace\f64(($l4 + 1240) & 0xFFFFFFFF);
goto B75;
B821:
namespace\f64(($l4 + 968) & 0xFFFFFFFF);
B820:
namespace\__storeI328($l4 + 792, 24);
goto B803;
B819:
namespace\f64(($l4 + 968) & 0xFFFFFFFF);
B818:
namespace\__storeI328($l4 + 792, 23);
goto B803;
B817:
namespace\f64(($l4 + 968) & 0xFFFFFFFF);
B816:
if ((((namespace\__loadI328U($l4 + 856)) === 0))) { goto B1849; }
namespace\__storeI64($l17 + 16, (namespace\__loadI64($l10 + 16)));
namespace\__storeI64($l17 + 8, (namespace\__loadI64($l10 + 8)));
namespace\__storeI64($l17, (namespace\__loadI64($l10)));
namespace\__storeI328($l4 + 792, 22);
goto B803;
B1849:
$t513 = namespace\__loadI32($l4 + 1144);
$t514 = namespace\__loadI64($l4 + 1152);
$t515 = namespace\__loadI64($l4 + 1160);
F2129::run($t513, $t514, $t515);
$t516 = namespace\__loadI32($l4 + 1168);
$t517 = namespace\__loadI64($l4 + 1176);
$t518 = namespace\__loadI64($l4 + 1184);
F2130::run($t516, $t517, $t518);
$t519 = namespace\__loadI32($l4 + 1192);
$t520 = namespace\__loadI64($l4 + 1200);
$t521 = namespace\__loadI64($l4 + 1208);
namespace\f315($t519, $t520, $t521);
$t522 = namespace\__loadI32($l4 + 1216);
$t523 = namespace\__loadI64($l4 + 1224);
$t524 = namespace\__loadI64($l4 + 1232);
namespace\f315($t522, $t523, $t524);
$l6 = 0;
if ((((namespace\__loadI64($l4 + 1256)) < 1))) { goto B75; }
namespace\f64(($l4 + 1240) & 0xFFFFFFFF);
goto B75;
B815:
namespace\f64(($l4 + 968) & 0xFFFFFFFF);
B814:
namespace\__storeI64($l4 + 736, $l21);
namespace\__storeI64($l4 + 728, $l20);
namespace\__storeI32($l4 + 724, $l18);
namespace\__storeI32($l4 + 720, $l6);
namespace\f65(($l4 + 376) & 0xFFFFFFFF, ($l4 + 720) & 0xFFFFFFFF);
$l20 = (namespace\__loadI64($l4 + 392));
$l21 = (namespace\__loadI64($l4 + 384));
$l6 = (namespace\__loadI32($l4 + 380));
$l18 = (namespace\__loadI32($l4 + 376));
if ((((namespace\__loadI64($l4 + 736)) < 1))) { goto B1900; }
namespace\f64(($l4 + 720) & 0xFFFFFFFF);
B1900:
namespace\__storeI64($l4 + 704, $l21);
namespace\__storeI32($l4 + 700, $l6);
namespace\__storeI32($l4 + 696, $l18);
namespace\__storeI64($l4 + 712, $l20);
F284::run(($l4 + 352) & 0xFFFFFFFF, ($l4 + 696) & 0xFFFFFFFF);
namespace\__storeI64($l4 + 816, (namespace\__loadI64($l4 + 368)));
namespace\__storeI64($l4 + 808, (namespace\__loadI64($l4 + 360)));
namespace\__storeI64($l4 + 800, (namespace\__loadI64($l4 + 352)));
if ((($l20 < 1))) { goto B1917; }
namespace\f64(($l4 + 696) & 0xFFFFFFFF);
B1917:
namespace\__storeI328($l4 + 792, 21);
goto B803;
B813:
namespace\f64(($l4 + 968) & 0xFFFFFFFF);
B812:
if (((($l20 & 255) !== 1))) { goto B1927; }
namespace\__storeI6432($l4 + 804, $l21);
namespace\__storeI328($l4 + 792, 9);
namespace\__storeI6432($l4 + 800, (($l20 >> 32) & 4294967295));
goto B803;
B1927:
$t538 = namespace\__loadI32($l4 + 1144);
$t539 = namespace\__loadI64($l4 + 1152);
$t540 = namespace\__loadI64($l4 + 1160);
F2129::run($t538, $t539, $t540);
$t541 = namespace\__loadI32($l4 + 1168);
$t542 = namespace\__loadI64($l4 + 1176);
$t543 = namespace\__loadI64($l4 + 1184);
F2130::run($t541, $t542, $t543);
$t544 = namespace\__loadI32($l4 + 1192);
$t545 = namespace\__loadI64($l4 + 1200);
$t546 = namespace\__loadI64($l4 + 1208);
namespace\f315($t544, $t545, $t546);
$t547 = namespace\__loadI32($l4 + 1216);
$t548 = namespace\__loadI64($l4 + 1224);
$t549 = namespace\__loadI64($l4 + 1232);
namespace\f315($t547, $t548, $t549);
$l6 = 0;
if ((((namespace\__loadI64($l4 + 1256)) < 1))) { goto B75; }
namespace\f64(($l4 + 1240) & 0xFFFFFFFF);
goto B75;
B811:
namespace\f64(($l4 + 968) & 0xFFFFFFFF);
B810:
if (((($l20 & 255) !== 1))) { goto B1960; }
namespace\__storeI6432($l4 + 804, $l21);
namespace\__storeI328($l4 + 792, 8);
namespace\__storeI6432($l4 + 800, (($l20 >> 32) & 4294967295));
goto B803;
B1960:
$t553 = namespace\__loadI32($l4 + 1144);
$t554 = namespace\__loadI64($l4 + 1152);
$t555 = namespace\__loadI64($l4 + 1160);
F2129::run($t553, $t554, $t555);
$t556 = namespace\__loadI32($l4 + 1168);
$t557 = namespace\__loadI64($l4 + 1176);
$t558 = namespace\__loadI64($l4 + 1184);
F2130::run($t556, $t557, $t558);
$t559 = namespace\__loadI32($l4 + 1192);
$t560 = namespace\__loadI64($l4 + 1200);
$t561 = namespace\__loadI64($l4 + 1208);
namespace\f315($t559, $t560, $t561);
$t562 = namespace\__loadI32($l4 + 1216);
$t563 = namespace\__loadI64($l4 + 1224);
$t564 = namespace\__loadI64($l4 + 1232);
namespace\f315($t562, $t563, $t564);
$l6 = 0;
if ((((namespace\__loadI64($l4 + 1256)) < 1))) { goto B75; }
namespace\f64(($l4 + 1240) & 0xFFFFFFFF);
goto B75;
B809:
namespace\f64(($l4 + 968) & 0xFFFFFFFF);
B808:
if ((((namespace\__loadI328U($l4 + 888)) !== 1))) { goto B1993; }
$l20 = (namespace\__loadI64($l14));
namespace\__storeI64($l14, 0);
namespace\__storeI64($l15, $l20);
$l20 = (namespace\__loadI64($l14 + 8));
namespace\__storeI64($l14 + 8, 0);
namespace\__storeI64($l15 + 8, $l20);
$l20 = (namespace\__loadI64($l14 + 16));
namespace\__storeI64($l14 + 16, 0);
namespace\__storeI64($l15 + 16, $l20);
namespace\__storeI64($l4 + 800, (namespace\__loadI64($l4 + 896)));
namespace\__storeI328($l4 + 792, 7);
goto B803;
B1993:
$t573 = namespace\__loadI32($l4 + 1144);
$t574 = namespace\__loadI64($l4 + 1152);
$t575 = namespace\__loadI64($l4 + 1160);
F2129::run($t573, $t574, $t575);
$t576 = namespace\__loadI32($l4 + 1168);
$t577 = namespace\__loadI64($l4 + 1176);
$t578 = namespace\__loadI64($l4 + 1184);
F2130::run($t576, $t577, $t578);
$t579 = namespace\__loadI32($l4 + 1192);
$t580 = namespace\__loadI64($l4 + 1200);
$t581 = namespace\__loadI64($l4 + 1208);
namespace\f315($t579, $t580, $t581);
$t582 = namespace\__loadI32($l4 + 1216);
$t583 = namespace\__loadI64($l4 + 1224);
$t584 = namespace\__loadI64($l4 + 1232);
namespace\f315($t582, $t583, $t584);
$l6 = 0;
if ((((namespace\__loadI64($l4 + 1256)) < 1))) { goto B75; }
namespace\f64(($l4 + 1240) & 0xFFFFFFFF);
goto B75;
B807:
namespace\f64(($l4 + 968) & 0xFFFFFFFF);
B806:
if ((((namespace\__loadI328U($l4 + 928)) !== 1))) { goto B2039; }
$l20 = (namespace\__loadI64($l13));
namespace\__storeI64($l13, 0);
namespace\__storeI64($l15, $l20);
$l20 = (namespace\__loadI64($l13 + 8));
namespace\__storeI64($l13 + 8, 0);
namespace\__storeI64($l15 + 8, $l20);
$l20 = (namespace\__loadI64($l13 + 16));
namespace\__storeI64($l13 + 16, 0);
namespace\__storeI64($l15 + 16, $l20);
namespace\__storeI64($l4 + 800, (namespace\__loadI64($l4 + 936)));
namespace\__storeI328($l4 + 792, 6);
goto B803;
B2039:
$t593 = namespace\__loadI32($l4 + 1144);
$t594 = namespace\__loadI64($l4 + 1152);
$t595 = namespace\__loadI64($l4 + 1160);
F2129::run($t593, $t594, $t595);
$t596 = namespace\__loadI32($l4 + 1168);
$t597 = namespace\__loadI64($l4 + 1176);
$t598 = namespace\__loadI64($l4 + 1184);
F2130::run($t596, $t597, $t598);
$t599 = namespace\__loadI32($l4 + 1192);
$t600 = namespace\__loadI64($l4 + 1200);
$t601 = namespace\__loadI64($l4 + 1208);
namespace\f315($t599, $t600, $t601);
$t602 = namespace\__loadI32($l4 + 1216);
$t603 = namespace\__loadI64($l4 + 1224);
$t604 = namespace\__loadI64($l4 + 1232);
namespace\f315($t602, $t603, $t604);
$l6 = 0;
if ((((namespace\__loadI64($l4 + 1256)) < 1))) { goto B75; }
namespace\f64(($l4 + 1240) & 0xFFFFFFFF);
goto B75;
B805:
namespace\f64(($l4 + 992) & 0xFFFFFFFF);
B804:
namespace\__storeI328($l4 + 792, 12);
B803:
$t607 = namespace\f69(($l4 + 1144) & 0xFFFFFFFF, 40, 3061604525);
namespace\__copy($__bloodpdfEngineM, $t607, ($l4 + 792) & 0xFFFFFFFF, 40);
$l18 = 0;
continue 1;
B802:
if ((((namespace\__loadI64($l4 + 984)) < 1))) { goto B2092; }
namespace\f64(($l4 + 968) & 0xFFFFFFFF);
B2092:
if ((($l24 < 1))) { goto B2098; }
namespace\f64(($l4 + 992) & 0xFFFFFFFF);
B2098:
$t611 = namespace\__loadI32($l4 + 1144);
$t612 = namespace\__loadI64($l4 + 1152);
$t613 = namespace\__loadI64($l4 + 1160);
F2129::run($t611, $t612, $t613);
$t614 = namespace\__loadI32($l4 + 1168);
$t615 = namespace\__loadI64($l4 + 1176);
$t616 = namespace\__loadI64($l4 + 1184);
F2130::run($t614, $t615, $t616);
$t617 = namespace\__loadI32($l4 + 1192);
$t618 = namespace\__loadI64($l4 + 1200);
$t619 = namespace\__loadI64($l4 + 1208);
namespace\f315($t617, $t618, $t619);
$t620 = namespace\__loadI32($l4 + 1216);
$t621 = namespace\__loadI64($l4 + 1224);
$t622 = namespace\__loadI64($l4 + 1232);
namespace\f315($t620, $t621, $t622);
$l6 = 0;
if ((((namespace\__loadI64($l4 + 1256)) < 1))) { goto B75; }
namespace\f64(($l4 + 1240) & 0xFFFFFFFF);
goto B75;
B86:
$l23 = $l21;
B85:
$l21 = ((($l23 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN))) ? $l24 : $l23;
$l6 = ($l22 + (($l23 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l20 = $l23;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l21 === $l20))) { goto B2134; }
$l30 = (namespace\__loadI648U($l6));
if ((((32 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B2133; }
if (((((((namespace\__shru64(4294981120, $l30)) & 0xFFFFFFFF)) & 1) === 0))) { goto B2133; }
$l21 = $l20;
B2134:
namespace\f67(($l4 + 176) & 0xFFFFFFFF, ($l4 + 1360) & 0xFFFFFFFF, $l23, $l21);
$l23 = (namespace\__loadI64($l4 + 192));
namespace\__storeI64($l4 + 1536, $l23);
namespace\__storeI64($l4 + 1528, (namespace\__loadI64($l4 + 184)));
namespace\__storeI32($l4 + 1524, (namespace\__loadI32($l4 + 180)));
$l22 = (namespace\__loadI32($l4 + 176));
namespace\__storeI32($l4 + 1520, $l22);
goto B84;
B2133:
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
continue 1;
}
B84:
namespace\f67(($l4 + 152) & 0xFFFFFFFF, ($l4 + 1360) & 0xFFFFFFFF, $l21, $l24);
$l20 = (namespace\__loadI64($l4 + 168));
namespace\__storeI64($l4 + 1352, $l20);
namespace\__storeI64($l4 + 1344, (namespace\__loadI64($l4 + 160)));
namespace\__storeI64($l4 + 1336, (namespace\__loadI64($l4 + 152)));
if ((((namespace\__loadI64($l4 + 1376)) < 1))) { goto B2171; }
namespace\f64(($l4 + 1360) & 0xFFFFFFFF);
B2171:
namespace\f65(($l4 + 128) & 0xFFFFFFFF, ($l4 + 1336) & 0xFFFFFFFF);
$l24 = (namespace\__loadI64($l4 + 144));
namespace\__storeI64($l4 + 1328, $l24);
namespace\__storeI64($l4 + 1320, (namespace\__loadI64($l4 + 136)));
namespace\__storeI64($l4 + 1312, (namespace\__loadI64($l4 + 128)));
if ((($l20 < 1))) { goto B2185; }
namespace\f64(($l4 + 1336) & 0xFFFFFFFF);
B2185:
F284::run(($l4 + 104) & 0xFFFFFFFF, ($l4 + 1312) & 0xFFFFFFFF);
$l20 = (namespace\__loadI64($l4 + 120));
$l21 = (namespace\__loadI64($l4 + 112));
$l18 = (namespace\__loadI32($l4 + 108));
$l6 = (namespace\__loadI32($l4 + 104));
if ((($l24 < 1))) { goto B2199; }
namespace\f64(($l4 + 1312) & 0xFFFFFFFF);
B2199:
namespace\__storeI32($l4 + 1476, $l18);
namespace\__storeI32($l4 + 1472, $l6);
namespace\__storeI64($l4 + 1488, $l20);
namespace\__storeI64($l4 + 1480, $l21);
$l18 = (int)(($l20 < -6917529027641081856));
$l21 = ($l18) ? (((($l20 >> 56) & 255)) & 31) : $l21;
if ((!((1 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B2213; }
$l6 = 0;
goto B2212;
B2213:
$t648 = ($l21 & 0xFFFFFFFF);
if ($t648 === 0) { goto B2211; } elseif ($t648 === 1) { goto B2221; } else { goto B2211; }
B2221:
$l6 = (namespace\__loadI328U((($l18) ? (($l4 + 1472) & 0xFFFFFFFF) : $l6)));
if ((($l6 === 105))) { goto B2210; }
$l6 = (int)(($l6 === 115));
B2212:
if ((($l20 < 1))) { goto B2231; }
namespace\f64(($l4 + 1472) & 0xFFFFFFFF);
B2231:
$l25 = 2;
if (($l6)) { goto B2208; }
if ((($l23 < 1))) { goto B2239; }
namespace\f64(($l4 + 1520) & 0xFFFFFFFF);
B2239:
$l6 = 1;
if ((($l27 < 1))) { goto B80; }
namespace\f64(($l4 + 1544) & 0xFFFFFFFF);
goto B80;
B2211:
$l25 = 0;
if ((($l20 < 1))) { goto B2208; }
goto B2209;
B2210:
$l25 = 1;
if ((($l20 < 1))) { goto B2208; }
B2209:
namespace\f64(($l4 + 1472) & 0xFFFFFFFF);
B2208:
namespace\__storeI64($l4 + 1064, (namespace\__loadI64($l4 + 1560)));
namespace\__storeI64($l4 + 1056, (namespace\__loadI64($l4 + 1552)));
namespace\__storeI64($l4 + 1048, (namespace\__loadI64($l4 + 1544)));
namespace\__storeI64($l4 + 1024, (namespace\__loadI64($l12)));
namespace\__storeI64($l4 + 1032, (namespace\__loadI64($l12 + 8)));
namespace\__storeI32($l4 + 1040, (namespace\__loadI32($l12 + 16)));
B83:
$l6 = 0;
goto B79;
B82:
$l6 = 1;
goto B80;
B81:
$l6 = 1;
if ((($l20 < 1))) { goto B80; }
namespace\f64(($l4 + 1360) & 0xFFFFFFFF);
B80:
$l22 = $l33;
$l26 = $l34;
$l25 = $l35;
B79:
if ((((namespace\__loadI64($l4 + 1088)) < 1))) { goto B2289; }
namespace\f64(($l4 + 1072) & 0xFFFFFFFF);
B2289:
if (($l6)) { goto B2295; }
namespace\__storeI3216($l4 + 1020, (namespace\__loadI3216U($l4 + 692)));
namespace\__storeI32($l4 + 1016, (namespace\__loadI32($l4 + 688)));
$l18 = 0;
namespace\__storeI32($l4 + 688, 0);
namespace\__storeI3216($l4 + 692, 0);
$l6 = (namespace\f69(($l4 + 1168) & 0xFFFFFFFF, 56, 3061604525));
namespace\__storeI32($l6 + 24, $l22);
namespace\__storeI328($l6 + 49, $l25);
namespace\__storeI328($l6 + 48, $l26);
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l4 + 1064)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l4 + 1056)));
namespace\__storeI64($l6, (namespace\__loadI64($l4 + 1048)));
namespace\__storeI64($l6 + 28, (namespace\__loadI64($l4 + 1024)));
namespace\__storeI64($l6 + 36, (namespace\__loadI64($l4 + 1032)));
namespace\__storeI32($l6 + 44, (namespace\__loadI32($l4 + 1040)));
namespace\__storeI32($l6 + 50, (namespace\__loadI32($l4 + 1016)));
namespace\__storeI3216($l6 + 54, (namespace\__loadI3216U($l4 + 1020)));
$l33 = $l22;
$l34 = $l26;
$l35 = $l25;
continue 1;
B2295:
break;
}
$t678 = namespace\__loadI32($l4 + 1144);
$t679 = namespace\__loadI64($l4 + 1152);
$t680 = namespace\__loadI64($l4 + 1160);
F2129::run($t678, $t679, $t680);
$t681 = namespace\__loadI32($l4 + 1168);
$t682 = namespace\__loadI64($l4 + 1176);
$t683 = namespace\__loadI64($l4 + 1184);
F2130::run($t681, $t682, $t683);
$t684 = namespace\__loadI32($l4 + 1192);
$t685 = namespace\__loadI64($l4 + 1200);
$t686 = namespace\__loadI64($l4 + 1208);
namespace\f315($t684, $t685, $t686);
$t687 = namespace\__loadI32($l4 + 1216);
$t688 = namespace\__loadI64($l4 + 1224);
$t689 = namespace\__loadI64($l4 + 1232);
namespace\f315($t687, $t688, $t689);
$l6 = 0;
if ((((namespace\__loadI64($l4 + 1256)) < 1))) { goto B75; }
namespace\f64(($l4 + 1240) & 0xFFFFFFFF);
goto B75;
B76:
$t692 = namespace\__loadI32($l4 + 1144);
$t693 = namespace\__loadI64($l4 + 1152);
$t694 = namespace\__loadI64($l4 + 1160);
F2129::run($t692, $t693, $t694);
$t695 = namespace\__loadI32($l4 + 1168);
$t696 = namespace\__loadI64($l4 + 1176);
$t697 = namespace\__loadI64($l4 + 1184);
F2130::run($t695, $t696, $t697);
$t698 = namespace\__loadI32($l4 + 1192);
$t699 = namespace\__loadI64($l4 + 1200);
$t700 = namespace\__loadI64($l4 + 1208);
namespace\f315($t698, $t699, $t700);
$t701 = namespace\__loadI32($l4 + 1216);
$t702 = namespace\__loadI64($l4 + 1224);
$t703 = namespace\__loadI64($l4 + 1232);
namespace\f315($t701, $t702, $t703);
$l6 = 0;
if ((((namespace\__loadI64($l4 + 1256)) < 1))) { goto B75; }
namespace\f64(($l4 + 1240) & 0xFFFFFFFF);
B75:
namespace\__storeI328($l0, $l6);
$__bloodpdfEngineG0 = ($l4 + 1568) & 0xFFFFFFFF;
}
}
