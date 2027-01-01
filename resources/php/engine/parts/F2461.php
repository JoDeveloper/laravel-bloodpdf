<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2461 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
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
$l5 = ($__bloodpdfEngineG0 - 704) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
namespace\__storeI64($l5 + 312, 0);
namespace\__storeI3216($l5 + 494, 0);
namespace\__storeI64($l5 + 320, 0);
namespace\__storeI64($l5 + 328, 0);
namespace\__storeI64($l5 + 336, 0);
namespace\__store24($l5 + 392, 0, 411, 1073950);
$l6 = (namespace\f63(($l5 + 392) & 0xFFFFFFFF, $l1));
if (((($l6 >= 0x80000000 ? $l6 - 0x100000000 : $l6) <= namespace\__s32(4294967295)))) { goto B24; }
if ((((namespace\__loadI328U($l0 + 491)) !== 1))) { goto B29; }
if (((namespace\f383(1240000, $l1)) & 1)) { goto B24; }
B29:
if ((((namespace\__loadI328U($l0 + 478)) !== 1))) { goto B37; }
if ((($l6 > 22))) { goto B37; }
if ((((1 << ($l6 & 31)) & 0xFFFFFFFF) & 6537216)) { goto B24; }
B37:
namespace\f65(($l5 + 240) & 0xFFFFFFFF, $l2);
namespace\__storeI64($l5 + 568, (namespace\__loadI64($l5 + 256)));
namespace\__storeI64($l5 + 560, (namespace\__loadI64($l5 + 248)));
namespace\__storeI64($l5 + 552, (namespace\__loadI64($l5 + 240)));
F1744::run(($l5 + 216) & 0xFFFFFFFF, ($l5 + 552) & 0xFFFFFFFF);
$l2 = 0;
namespace\__storeI32($l5 + 532, 0);
$l7 = (namespace\__loadI64($l5 + 232));
namespace\__storeI64($l5 + 544, $l7);
$l8 = (namespace\__loadI64($l5 + 224));
namespace\__storeI64($l5 + 536, $l8);
$l1 = (namespace\__loadI32($l5 + 216));
namespace\__storeI32($l5 + 528, $l1);
$l9 = (int)(($l7 < -6917529027641081856));
$l8 = namespace\__add64((($l9) ? (((($l7 >> 56) & 255)) & 31) : $l8), -4);
if ((((3 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B67; }
$l9 = ($l9) ? (($l5 + 528) & 0xFFFFFFFF) : $l1;
$l1 = 0;
$l10 = 0;
$t17 = ($l8 & 0xFFFFFFFF);
if ($t17 === 0) { goto B75; } elseif ($t17 === 1) { goto B76; } elseif ($t17 === 2) { goto B65; } elseif ($t17 === 3) { goto B77; } else { goto B75; }
B77:
if (((namespace\f21($l9, 1051369, 7)))) { goto B81; }
if ((($l7 < 1))) { goto B85; }
namespace\f64(($l5 + 528) & 0xFFFFFFFF);
B85:
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B24; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
goto B24;
B81:
$l1 = (int)(((namespace\f21($l9, 1055786, 7)) === 0));
$l10 = $l1;
goto B65;
B76:
$l1 = (int)(((namespace\f21($l9, 1051849, 5)) === 0));
goto B66;
B75:
$l2 = (int)(((namespace\__loadI32($l9)) === 1701736302));
B67:
$l1 = 0;
B66:
$l10 = 0;
B65:
$l9 = ($l6 + 4294967270) & 0xFFFFFFFF;
if ((($l9 > 8))) { goto B171; }
if ((((1 << ($l9 & 31)) & 0xFFFFFFFF) & 505)) { goto B170; }
B171:
if ((((($l6 + 4294967285) & 0xFFFFFFFF) >= 3))) { goto B166; }
if ((($l7 < 1))) { goto B180; }
namespace\f64(($l5 + 528) & 0xFFFFFFFF);
B180:
if ((($l6 !== 11))) { goto B168; }
if ((($l1 === 0))) { goto B169; }
$l7 = 4607182418800017408;
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B115; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
goto B115;
B170:
if ((($l7 < 1))) { goto B196; }
namespace\f64(($l5 + 528) & 0xFFFFFFFF);
B196:
if ((((($l1 | $l2) & 1) === 0))) { goto B201; }
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B204; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
B204:
namespace\__storeI64($l5 + 508, 0);
namespace\__storeI32($l5 + 504, 1097352);
namespace\__storeI64($l5 + 516, 0);
namespace\__storeI32($l5 + 524, 0);
goto B112;
B201:
F2467::run(($l5 + 496) & 0xFFFFFFFF, ($l5 + 552) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l5 + 568)) > 0))) { goto B165; }
goto B113;
B169:
F2056::run(($l5 + 8) & 0xFFFFFFFF, ($l5 + 552) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l5 + 16));
$l8 = (namespace\__loadI64($l5 + 8));
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B167; }
goto B117;
B168:
if (($l10)) { goto B118; }
if (($l1)) { goto B234; }
F2056::run(($l5 + 24) & 0xFFFFFFFF, ($l5 + 552) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l5 + 32));
$l8 = (namespace\__loadI64($l5 + 24));
if ((((namespace\__loadI64($l5 + 568)) >= 1))) { goto B117; }
if ((($l8 === 1))) { goto B116; }
goto B24;
B234:
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B24; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
goto B24;
B167:
if ((($l8 !== 1))) { goto B24; }
goto B115;
B166:
if ((((($l6 + 4294967293) & 0xFFFFFFFF) < 2))) { goto B119; }
if ((((($l6 + 4294967275) & 0xFFFFFFFF) >= 2))) { goto B285; }
if ((($l7 < 1))) { goto B288; }
namespace\f64(($l5 + 528) & 0xFFFFFFFF);
B288:
if ((($l10 === 0))) { goto B284; }
$l4 = 0.0;
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B283; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
goto B283;
B285:
$t60 = $l6;
if ($t60 === 0) { goto B280; } elseif ($t60 === 1) { goto B279; } elseif ($t60 === 2) { goto B278; } elseif ($t60 === 3) { goto B261; } elseif ($t60 === 4) { goto B261; } elseif ($t60 === 5) { goto B277; } elseif ($t60 === 6) { goto B276; } elseif ($t60 === 7) { goto B275; } elseif ($t60 === 8) { goto B274; } elseif ($t60 === 9) { goto B273; } elseif ($t60 === 10) { goto B272; } elseif ($t60 === 11) { goto B261; } elseif ($t60 === 12) { goto B261; } elseif ($t60 === 13) { goto B261; } elseif ($t60 === 14) { goto B271; } elseif ($t60 === 15) { goto B270; } elseif ($t60 === 16) { goto B282; } elseif ($t60 === 17) { goto B269; } elseif ($t60 === 18) { goto B268; } elseif ($t60 === 19) { goto B281; } elseif ($t60 === 20) { goto B267; } elseif ($t60 === 21) { goto B261; } elseif ($t60 === 22) { goto B261; } elseif ($t60 === 23) { goto B266; } elseif ($t60 === 24) { goto B265; } elseif ($t60 === 25) { goto B264; } elseif ($t60 === 26) { goto B261; } elseif ($t60 === 27) { goto B263; } elseif ($t60 === 28) { goto B262; } else { goto B261; }
B284:
if ((($l1 === 0))) { goto B305; }
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B24; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
goto B24;
B305:
$l3 = (namespace\__loadF64($l0 + 440));
F1982::run(($l5 + 104) & 0xFFFFFFFF, ($l5 + 552) & 0xFFFFFFFF, $l3, $l3, $l4);
$l7 = (namespace\__loadI64($l5 + 112));
$l8 = (namespace\__loadI64($l5 + 104));
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B321; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
B321:
$l4 = (($l8 === 0)) ? (0.0) : (\unpack('e', \pack('q', $l7))[1]);
B283:
if ((($l6 !== 21))) { goto B329; }
namespace\__storeF64($l0 + 448, $l4);
goto B24;
B329:
namespace\__storeF64($l0 + 456, $l4);
goto B24;
B282:
if (($l10)) { goto B142; }
if (($l1)) { goto B346; }
$l1 = (namespace\f63(1239832, ($l5 + 528) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l5 + 544)) < 1))) { goto B351; }
namespace\f64(($l5 + 528) & 0xFFFFFFFF);
B351:
$t75 = $l1;
if ($t75 === 0) { goto B344; } elseif ($t75 === 1) { goto B343; } elseif ($t75 === 2) { goto B342; } elseif ($t75 === 3) { goto B341; } else { goto B345; }
B346:
if ((($l7 < 1))) { goto B360; }
namespace\f64(($l5 + 528) & 0xFFFFFFFF);
B360:
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B24; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
goto B24;
B345:
$l4 = (F2043::run(($l5 + 552) & 0xFFFFFFFF, 400.0));
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B373; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
B373:
$l4 = (namespace\f372($l4, 100.0, 900.0));
$l1 = (($l4 != $l4)) ? 0 : (namespace\__sat_u32((namespace\__fmin((namespace\__fmax($l4, (0.0))), (65535.0)))));
goto B340;
B344:
$l1 = 700;
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B340; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
goto B340;
B343:
$l1 = 700;
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B340; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
goto B340;
B342:
$l1 = 400;
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B340; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
goto B340;
B341:
$l1 = 300;
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B340; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
B340:
namespace\__storeI3216($l0 + 472, $l1);
goto B24;
B281:
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B147; }
goto B148;
B280:
if ((($l7 < 1))) { goto B419; }
namespace\f64(($l5 + 528) & 0xFFFFFFFF);
B419:
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B424; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
B424:
namespace\__storeI328($l0 + 486, ($l1 ^ 1) & $l2);
goto B24;
B279:
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B433; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
B433:
if (($l10)) { goto B120; }
goto B121;
B278:
if ((($l7 < 1))) { goto B443; }
namespace\f64(($l5 + 528) & 0xFFFFFFFF);
B443:
if (($l10)) { goto B122; }
goto B123;
B277:
if ((($l7 < 1))) { goto B452; }
namespace\f64(($l5 + 528) & 0xFFFFFFFF);
B452:
if (($l10)) { goto B124; }
goto B125;
B276:
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B461; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
B461:
if (($l10)) { goto B126; }
goto B127;
B275:
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B471; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
B471:
if (($l10)) { goto B128; }
goto B129;
B274:
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B481; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
B481:
if (($l10)) { goto B130; }
goto B131;
B273:
if ((($l7 < 1))) { goto B491; }
namespace\f64(($l5 + 528) & 0xFFFFFFFF);
B491:
if ((($l10 | $l2) & 1)) { goto B132; }
if (($l1)) { goto B133; }
$t115 = namespace\__loadF64($l0 + 440);
F2465::run(($l5 + 312) & 0xFFFFFFFF, ($l5 + 552) & 0xFFFFFFFF, $l3, $t115, $l4);
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B502; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
B502:
if (((namespace\__loadI328U($l5 + 312)))) { goto B135; }
$l8 = 0;
$l6 = 0;
$l1 = 0;
$l7 = 0;
goto B134;
B272:
if ((($l7 < 1))) { goto B517; }
namespace\f64(($l5 + 528) & 0xFFFFFFFF);
B517:
if (($l10)) { goto B136; }
goto B137;
B271:
if ((($l7 < 1))) { goto B526; }
namespace\f64(($l5 + 528) & 0xFFFFFFFF);
B526:
if (($l1)) { goto B139; }
goto B138;
B270:
if ((($l7 < 1))) { goto B535; }
namespace\f64(($l5 + 528) & 0xFFFFFFFF);
B535:
if (($l1)) { goto B141; }
goto B140;
B269:
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B544; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
B544:
if (($l10)) { goto B143; }
goto B144;
B268:
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B554; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
B554:
if (($l10)) { goto B145; }
goto B146;
B267:
if ((((namespace\__loadI64($l5 + 568)) >= 1))) { goto B148; }
goto B147;
B266:
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B569; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
B569:
if (($l1)) { goto B152; }
goto B151;
B265:
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B579; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
B579:
if (($l1)) { goto B156; }
goto B155;
B264:
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B589; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
B589:
if (($l10)) { goto B157; }
goto B158;
B263:
if ((($l7 < 1))) { goto B599; }
namespace\f64(($l5 + 528) & 0xFFFFFFFF);
B599:
if ((($l1 | $l2) & 1)) { goto B160; }
goto B159;
B262:
if ((($l7 < 1))) { goto B608; }
namespace\f64(($l5 + 528) & 0xFFFFFFFF);
B608:
if (($l1)) { goto B163; }
goto B164;
B261:
if ((($l7 < 1))) { goto B617; }
namespace\f64(($l5 + 528) & 0xFFFFFFFF);
B617:
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B24; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
goto B24;
B165:
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
goto B113;
B164:
$l7 = (namespace\__loadI64($l5 + 568));
namespace\__storeI64($l5 + 280, $l7);
namespace\__storeI64($l5 + 272, (namespace\__loadI64($l5 + 560)));
namespace\__storeI64($l5 + 264, (namespace\__loadI64($l5 + 552)));
if ((($l7 > 0))) { goto B162; }
if ((($l7 === -5764607523034234880))) { goto B162; }
goto B161;
B163:
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B644; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
B644:
if ((((namespace\__loadI64($l0 + 368)) < 1))) { goto B650; }
namespace\f64(($l0 + 352) & 0xFFFFFFFF);
B650:
namespace\__storeI64($l0 + 356, 0);
namespace\__storeI32($l0 + 352, 1097352);
namespace\__storeI64($l0 + 364, 0);
namespace\__storeI32($l0 + 372, 0);
goto B24;
B162:
namespace\f73(($l5 + 264) & 0xFFFFFFFF);
B161:
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B664; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
B664:
$l1 = ($l0 + 352) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 368)) < 1))) { goto B671; }
namespace\f64($l1);
B671:
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l5 + 280)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l5 + 272)));
namespace\__storeI64($l1, (namespace\__loadI64($l5 + 264)));
goto B24;
B160:
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B685; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
B685:
if ((((namespace\__loadI64($l0 + 392)) < 1))) { goto B691; }
namespace\f64(($l0 + 376) & 0xFFFFFFFF);
B691:
namespace\__storeI64($l0 + 380, 0);
namespace\__storeI32($l0 + 376, 1097352);
namespace\__storeI64($l0 + 388, 0);
namespace\__storeI32($l0 + 396, 0);
goto B24;
B159:
$l7 = (namespace\__loadI64($l5 + 568));
namespace\__storeI64($l5 + 304, $l7);
namespace\__storeI64($l5 + 296, (namespace\__loadI64($l5 + 560)));
namespace\__storeI64($l5 + 288, (namespace\__loadI64($l5 + 552)));
if ((($l7 > 0))) { goto B711; }
if ((($l7 !== -5764607523034234880))) { goto B710; }
B711:
namespace\f73(($l5 + 288) & 0xFFFFFFFF);
B710:
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B719; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
B719:
$l1 = ($l0 + 376) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 392)) < 1))) { goto B726; }
namespace\f64($l1);
B726:
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l5 + 304)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l5 + 296)));
namespace\__storeI64($l1, (namespace\__loadI64($l5 + 288)));
goto B24;
B158:
if (($l1)) { goto B741; }
$l7 = (namespace\__loadI64($l5 + 544));
$t184 = namespace\__loadI64($l5 + 536);
$l1 = (int)(($l7 < -6917529027641081856));
$l11 = ($l1) ? (((($l7 >> 56) & 255)) & 31) : $t184;
$t185 = namespace\__loadI32($l5 + 528);
$l2 = ($l1) ? (($l5 + 528) & 0xFFFFFFFF) : $t185;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = 0;
if ((!(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B740; }
$l1 = ($l2 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l7 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === $l7))) { goto B740; }
$l8 = (namespace\__loadI648U($l1));
if ((((32 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B764; }
if (((((namespace\__shru64(4294981120, $l8)) & 0xFFFFFFFF)) & 1)) { goto B763; }
B764:
$l12 = ((($l7 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l11 : $l7;
$l8 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l8 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B777; }
$l13 = (namespace\__loadI648U($l1));
if ((((32 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B776; }
if (((((((namespace\__shru64(4294981120, $l13)) & 0xFFFFFFFF)) & 1) === 0))) { goto B776; }
$l12 = $l8;
B777:
namespace\f521(($l5 + 192) & 0xFFFFFFFF, ($l5 + 528) & 0xFFFFFFFF, $l7, $l12, 1, 3829674283);
namespace\__storeI32($l5 + 628, (namespace\__loadI32($l5 + 196)));
$l9 = (namespace\__loadI32($l5 + 192));
namespace\__storeI32($l5 + 624, $l9);
$l7 = (namespace\__loadI64($l5 + 208));
$t198 = namespace\__loadI64($l5 + 200);
$l10 = (int)(($l7 < -6917529027641081856));
$l7 = namespace\__add64((($l10) ? (((($l7 >> 56) & 255)) & 31) : $t198), -4);
$l1 = ($l7 & 0xFFFFFFFF);
if ((((2 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { continue 3; }
$t200 = $l1;
if ($t200 === 0) { goto B803; } elseif ($t200 === 1) { continue 3; } elseif ($t200 === 2) { goto B804; } else { goto B803; }
B804:
$l1 = ($l10) ? (($l5 + 624) & 0xFFFFFFFF) : $l9;
if (((namespace\f21($l1, 1058784, 6)))) { goto B802; }
$l6 = 1;
goto B740;
B803:
if ((((namespace\__loadI32((($l10) ? (($l5 + 624) & 0xFFFFFFFF) : $l9))) !== 1819044198))) { continue 3; }
goto B740;
B802:
if (((namespace\f21($l1, 1055763, 6)))) { continue 3; }
goto B740;
B776:
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B763:
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
continue 1;
}
break;
}
B741:
if ((((namespace\__loadI64($l5 + 544)) < 1))) { goto B24; }
namespace\f64(($l5 + 528) & 0xFFFFFFFF);
goto B24;
B740:
if ((((namespace\__loadI64($l5 + 544)) < 1))) { goto B843; }
namespace\f64(($l5 + 528) & 0xFFFFFFFF);
B843:
namespace\__storeI328($l0 + 489, $l6);
goto B24;
B157:
if ((((namespace\__loadI64($l5 + 544)) < 1))) { goto B852; }
namespace\f64(($l5 + 528) & 0xFFFFFFFF);
B852:
namespace\__storeI328($l0 + 489, 0);
goto B24;
B156:
$l1 = 0;
if ((((namespace\__loadI64($l5 + 544)) < 1))) { goto B153; }
goto B154;
B155:
$l1 = 0;
$l7 = (namespace\__loadI64($l5 + 544));
$t216 = namespace\__loadI64($l5 + 536);
$l6 = (int)(($l7 < -6917529027641081856));
if ((((($l6) ? (((($l7 >> 56) & 255)) & 31) : $t216) !== 18))) { goto B868; }
$t218 = namespace\__loadI32($l5 + 528);
$l1 = (int)(((namespace\f21(($l6) ? (($l5 + 528) & 0xFFFFFFFF) : $t218, 1058772, 18)) === 0));
B868:
if ((($l7 < 1))) { goto B153; }
B154:
namespace\f64(($l5 + 528) & 0xFFFFFFFF);
B153:
namespace\__storeI328($l0 + 488, $l1);
goto B24;
B152:
$l1 = 0;
if ((((namespace\__loadI64($l5 + 544)) < 1))) { goto B149; }
goto B150;
B151:
$l1 = 0;
$l7 = (namespace\__loadI64($l5 + 544));
$t224 = namespace\__loadI64($l5 + 536);
$l6 = (int)(($l7 < -6917529027641081856));
if ((((($l6) ? (((($l7 >> 56) & 255)) & 31) : $t224) !== 7))) { goto B894; }
$t226 = namespace\__loadI32($l5 + 528);
$l1 = (int)(((namespace\f21(($l6) ? (($l5 + 528) & 0xFFFFFFFF) : $t226, 1058541, 7)) === 0));
B894:
if ((($l7 < 1))) { goto B149; }
B150:
namespace\f64(($l5 + 528) & 0xFFFFFFFF);
B149:
namespace\__storeI328($l0 + 487, $l1);
goto B24;
B148:
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
B147:
if ((($l10 === 0))) { goto B915; }
if ((((namespace\__loadI64($l5 + 544)) < 1))) { goto B918; }
namespace\f64(($l5 + 528) & 0xFFFFFFFF);
B918:
if ((((namespace\__loadI64($l0 + 200)) < 1))) { goto B924; }
namespace\f64(($l0 + 184) & 0xFFFFFFFF);
B924:
namespace\__store24($l0 + 184, 0, 4, 1054303);
goto B24;
B915:
if (($l1)) { goto B936; }
$l1 = ($l0 + 184) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 200)) < 1))) { goto B940; }
namespace\f64($l1);
B940:
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l5 + 544)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l5 + 536)));
namespace\__storeI64($l1, (namespace\__loadI64($l5 + 528)));
goto B24;
B936:
if ((((namespace\__loadI64($l5 + 544)) < 1))) { goto B24; }
namespace\f64(($l5 + 528) & 0xFFFFFFFF);
goto B24;
B146:
if (($l1)) { goto B960; }
$l1 = ($l0 + 160) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 176)) < 1))) { goto B964; }
namespace\f64($l1);
B964:
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l5 + 544)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l5 + 536)));
namespace\__storeI64($l1, (namespace\__loadI64($l5 + 528)));
goto B24;
B960:
if ((((namespace\__loadI64($l5 + 544)) < 1))) { goto B24; }
namespace\f64(($l5 + 528) & 0xFFFFFFFF);
goto B24;
B145:
if ((((namespace\__loadI64($l5 + 544)) < 1))) { goto B984; }
namespace\f64(($l5 + 528) & 0xFFFFFFFF);
B984:
if ((((namespace\__loadI64($l0 + 176)) < 1))) { goto B990; }
namespace\f64(($l0 + 160) & 0xFFFFFFFF);
B990:
namespace\__store24($l0 + 160, 0, 5, 1050812);
goto B24;
B144:
if (($l1)) { goto B1002; }
$l1 = (namespace\f63(1240480, ($l5 + 528) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l5 + 544)) < 1))) { goto B1007; }
namespace\f64(($l5 + 528) & 0xFFFFFFFF);
B1007:
namespace\__storeI328($l0 + 482, ($l1) ? ((($l1 === 1)) ? 2 : 0) : 1);
goto B24;
B1002:
if ((((namespace\__loadI64($l5 + 544)) < 1))) { goto B24; }
namespace\f64(($l5 + 528) & 0xFFFFFFFF);
goto B24;
B143:
if ((((namespace\__loadI64($l5 + 544)) < 1))) { goto B1022; }
namespace\f64(($l5 + 528) & 0xFFFFFFFF);
B1022:
namespace\__storeI328($l0 + 482, 0);
goto B24;
B142:
if ((($l7 < 1))) { goto B1031; }
namespace\f64(($l5 + 528) & 0xFFFFFFFF);
B1031:
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B1036; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
B1036:
namespace\__storeI3216($l0 + 472, 400);
goto B24;
B141:
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B24; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
goto B24;
B140:
$l3 = (namespace\__loadF64($l0 + 440));
F1982::run(($l5 + 176) & 0xFFFFFFFF, ($l5 + 552) & 0xFFFFFFFF, $l3, $l3, $l4);
$l7 = (namespace\__loadI64($l5 + 184));
$l8 = (namespace\__loadI64($l5 + 176));
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B1058; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
B1058:
if ((($l8 !== 1))) { goto B24; }
if (((((int)(((\unpack('e', \pack('q', $l7))[1]) > (0.0)))) === 0))) { goto B24; }
namespace\__storeI64($l0 + 440, $l7);
goto B24;
B139:
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B24; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
goto B24;
B138:
F1236::run(($l5 + 464) & 0xFFFFFFFF, ($l5 + 552) & 0xFFFFFFFF, 44);
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B1078; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
B1078:
namespace\__zero24($l5 + 440);
$l13 = (namespace\__loadI64($l5 + 472));
$l8 = $l13;
$l2 = (namespace\__loadI32($l5 + 464));
$l1 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B1093; }
namespace\f65(($l5 + 152) & 0xFFFFFFFF, $l1);
$l7 = (namespace\__loadI64($l5 + 168));
namespace\__storeI64($l5 + 432, $l7);
$l11 = (namespace\__loadI64($l5 + 160));
namespace\__storeI64($l5 + 424, $l11);
namespace\__storeI64($l5 + 416, (namespace\__loadI64($l5 + 152)));
if (((((($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $l11) === 0))) { goto B1108; }
$l6 = (namespace\f74(($l5 + 440) & 0xFFFFFFFF, 24, 2743731083));
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l5 + 432)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l5 + 424)));
namespace\__storeI64($l6, (namespace\__loadI64($l5 + 416)));
goto B1107;
B1108:
if ((($l7 < 1))) { goto B1107; }
namespace\f64(($l5 + 416) & 0xFFFFFFFF);
B1107:
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
B1093:
$t290 = namespace\__loadI64($l5 + 480);
namespace\f344($l2, $l13, $t290);
if ((((namespace\__loadI64($l5 + 448)) === 0))) { goto B1132; }
$t293 = namespace\__loadI32($l0 + 136);
$t294 = namespace\__loadI64($l0 + 144);
$t295 = namespace\__loadI64($l0 + 152);
namespace\f344($t293, $t294, $t295);
namespace\__storeI64($l0 + 152, (namespace\__loadI64($l5 + 456)));
namespace\__storeI64($l0 + 144, (namespace\__loadI64($l5 + 448)));
namespace\__storeI64($l0 + 136, (namespace\__loadI64($l5 + 440)));
goto B24;
B1132:
$t299 = namespace\__loadI32($l5 + 440);
$t300 = namespace\__loadI64($l5 + 456);
namespace\f344($t299, 0, $t300);
goto B24;
B137:
if (($l1)) { goto B1153; }
$t302 = namespace\__loadF64($l0 + 440);
F1982::run(($l5 + 136) & 0xFFFFFFFF, ($l5 + 552) & 0xFFFFFFFF, $l3, $t302, $l4);
$l7 = (namespace\__loadI64($l5 + 144));
$l8 = (namespace\__loadI64($l5 + 136));
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B1162; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
B1162:
namespace\__storeF64($l0 + 408, (($l8 === 0)) ? (0.0) : (\unpack('e', \pack('q', $l7))[1]));
goto B24;
B1153:
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B24; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
goto B24;
B136:
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B1177; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
B1177:
namespace\__storeI64($l0 + 408, 0);
goto B24;
B135:
$l7 = (namespace\__loadI64($l5 + 336));
$l8 = (namespace\__loadI64($l5 + 328));
$l1 = (namespace\__loadI32($l5 + 324));
$l6 = (namespace\__loadI32($l5 + 320));
B134:
if ((((namespace\__loadI64($l0 + 128)) === 0))) { goto B1195; }
namespace\f85((namespace\__loadI6432U($l0 + 112)));
B1195:
namespace\__storeI64($l0 + 128, $l7);
namespace\__storeI64($l0 + 120, $l8);
namespace\__storeI32($l0 + 116, $l1);
namespace\__storeI32($l0 + 112, $l6);
goto B24;
B133:
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B24; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
goto B24;
B132:
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B1214; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
B1214:
$l1 = ($l0 + 112) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 128)) === 0))) { goto B1221; }
namespace\f85((namespace\__loadI6432U($l1)));
B1221:
namespace\__zero24($l1);
goto B24;
B131:
if (($l1)) { goto B1233; }
$l1 = 0;
$l7 = (namespace\__loadI64($l5 + 544));
$t327 = namespace\__loadI64($l5 + 536);
$l6 = (int)(($l7 < -6917529027641081856));
if ((((($l6) ? (((($l7 >> 56) & 255)) & 31) : $t327) !== 7))) { goto B1237; }
$t329 = namespace\__loadI32($l5 + 528);
$l1 = (int)(((namespace\f21(($l6) ? (($l5 + 528) & 0xFFFFFFFF) : $t329, 1059842, 7)) === 0));
B1237:
if ((($l7 < 1))) { goto B1248; }
namespace\f64(($l5 + 528) & 0xFFFFFFFF);
B1248:
namespace\__storeI328($l0 + 481, $l1);
goto B24;
B1233:
if ((((namespace\__loadI64($l5 + 544)) < 1))) { goto B24; }
namespace\f64(($l5 + 528) & 0xFFFFFFFF);
goto B24;
B130:
if ((((namespace\__loadI64($l5 + 544)) < 1))) { goto B1262; }
namespace\f64(($l5 + 528) & 0xFFFFFFFF);
B1262:
namespace\__storeI328($l0 + 481, 0);
goto B24;
B129:
if (($l1)) { goto B1271; }
$l1 = (namespace\f63(1239928, ($l5 + 528) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l5 + 544)) < 1))) { goto B1276; }
namespace\f64(($l5 + 528) & 0xFFFFFFFF);
B1276:
namespace\__storeI328($l0 + 480, ($l1) ? ((($l1 === 1)) ? 2 : 0) : 1);
goto B24;
B1271:
if ((((namespace\__loadI64($l5 + 544)) < 1))) { goto B24; }
namespace\f64(($l5 + 528) & 0xFFFFFFFF);
goto B24;
B128:
if ((((namespace\__loadI64($l5 + 544)) < 1))) { goto B1291; }
namespace\f64(($l5 + 528) & 0xFFFFFFFF);
B1291:
namespace\__storeI328($l0 + 480, 0);
goto B24;
B127:
if (($l1)) { goto B1300; }
$l1 = (namespace\f63(1239976, ($l5 + 528) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l5 + 544)) < 1))) { goto B1305; }
namespace\f64(($l5 + 528) & 0xFFFFFFFF);
B1305:
namespace\__storeI328($l0 + 479, ($l1) ? ((($l1 === 1)) ? 2 : 0) : 1);
goto B24;
B1300:
if ((((namespace\__loadI64($l5 + 544)) < 1))) { goto B24; }
namespace\f64(($l5 + 528) & 0xFFFFFFFF);
goto B24;
B126:
if ((((namespace\__loadI64($l5 + 544)) < 1))) { goto B1320; }
namespace\f64(($l5 + 528) & 0xFFFFFFFF);
B1320:
namespace\__storeI328($l0 + 479, 0);
goto B24;
B125:
if (($l1)) { goto B1329; }
$t353 = namespace\__loadF64($l0 + 440);
F1982::run(($l5 + 120) & 0xFFFFFFFF, ($l5 + 552) & 0xFFFFFFFF, $l3, $t353, $l4);
$l8 = (namespace\__loadI64($l5 + 128));
$l7 = (namespace\__loadI64($l5 + 120));
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B1338; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
B1338:
if ((($l7 !== 1))) { goto B24; }
$l4 = 0.0;
$l3 = \unpack('e', \pack('q', $l8))[1];
if (((((int)(($l3 >= (0.0)))) === 0))) { goto B1347; }
$l4 = $l3;
if ((($l3 != (0.0)))) { goto B1347; }
$l4 = 0.0;
B1347:
namespace\__storeF64($l0 + 400, $l4);
goto B24;
B1329:
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B24; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
goto B24;
B124:
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B1365; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
B1365:
namespace\__storeI64($l0 + 400, 4607182418800017408);
goto B24;
B123:
if (($l1)) { goto B1374; }
$t366 = namespace\__loadI32($l0 + 474);
$l7 = (F2054::run(($l5 + 552) & 0xFFFFFFFF, $t366));
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B1380; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
B1380:
if (((($l7 & 255) !== 1))) { goto B24; }
namespace\__storeI6432($l0 + 474, (($l7 >> 8) & 72057594037927935));
goto B24;
B1374:
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B24; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
goto B24;
B122:
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B1397; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
B1397:
namespace\__storeI32($l0 + 474, 4278190080);
goto B24;
B121:
if (($l1)) { goto B1406; }
$l1 = (namespace\f383(1239904, ($l5 + 528) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l5 + 544)) < 1))) { goto B1411; }
namespace\f64(($l5 + 528) & 0xFFFFFFFF);
B1411:
namespace\__storeI328($l0 + 485, ($l1 ^ 4294967295) & 1);
goto B24;
B1406:
if ((((namespace\__loadI64($l5 + 544)) < 1))) { goto B24; }
namespace\f64(($l5 + 528) & 0xFFFFFFFF);
goto B24;
B120:
if ((((namespace\__loadI64($l5 + 544)) < 1))) { goto B1426; }
namespace\f64(($l5 + 528) & 0xFFFFFFFF);
B1426:
namespace\__storeI328($l0 + 485, 1);
goto B24;
B119:
if ((($l7 < 1))) { goto B1435; }
namespace\f64(($l5 + 528) & 0xFFFFFFFF);
B1435:
if ((($l10 === 0))) { goto B1441; }
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B1444; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
B1444:
$l9 = 0;
$l10 = (int)(($l6 === 3));
$l1 = ($l10) ? 4278190080 : 0;
$l14 = 1097352;
$l7 = 0;
$l8 = 0;
$l2 = 0;
goto B1440;
B1441:
if (($l1)) { goto B1467; }
namespace\f65(($l5 + 80) & 0xFFFFFFFF, ($l5 + 552) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l5 + 96));
namespace\__storeI64($l5 + 696, $l11);
$l13 = (namespace\__loadI64($l5 + 88));
namespace\__storeI64($l5 + 688, $l13);
namespace\__storeI32($l5 + 684, (namespace\__loadI32($l5 + 84)));
$l9 = (namespace\__loadI32($l5 + 80));
namespace\__storeI32($l5 + 680, $l9);
F1744::run(($l5 + 56) & 0xFFFFFFFF, ($l5 + 680) & 0xFFFFFFFF);
namespace\__storeI32($l5 + 660, 0);
$l7 = (namespace\__loadI64($l5 + 72));
namespace\__storeI64($l5 + 672, $l7);
$l8 = (namespace\__loadI64($l5 + 64));
namespace\__storeI64($l5 + 664, $l8);
$l1 = (namespace\__loadI32($l5 + 56));
namespace\__storeI32($l5 + 656, $l1);
$l2 = (int)(($l7 < -6917529027641081856));
$l8 = ($l2) ? (((($l7 >> 56) & 255)) & 31) : $l8;
if ((($l8 !== 4))) { goto B1495; }
if ((((namespace\__loadI32((($l2) ? (($l5 + 656) & 0xFFFFFFFF) : $l1))) === 1701736302))) { goto B1494; }
B1495:
$l13 = (($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $l13;
if ((($l13 !== 0))) { goto B1493; }
B1494:
if ((($l7 < 1))) { goto B1508; }
namespace\f64(($l5 + 656) & 0xFFFFFFFF);
B1508:
$l14 = 1097352;
$l8 = 0;
if ((($l11 < 1))) { goto B1461; }
namespace\f64(($l5 + 680) & 0xFFFFFFFF);
goto B1461;
B1493:
$l2 = 0;
if ((($l8 !== 12))) { goto B1521; }
$l2 = (int)(((namespace\f21((($l7 < -6917529027641081856)) ? (($l5 + 656) & 0xFFFFFFFF) : $l1, 1053324, 12)) === 0));
B1521:
if ((($l7 < 1))) { goto B1527; }
namespace\f64(($l5 + 656) & 0xFFFFFFFF);
B1527:
if ((($l2 === 0))) { goto B1532; }
$l2 = 0;
$l14 = 1097352;
$l9 = 1;
$l8 = 0;
if ((($l11 < 1))) { goto B1462; }
namespace\f64(($l5 + 680) & 0xFFFFFFFF);
$l2 = 0;
goto B1462;
B1532:
F1075::run(($l5 + 40) & 0xFFFFFFFF, ($l5 + 680) & 0xFFFFFFFF, 1244328);
if ((((namespace\__loadI64($l5 + 40)) !== 0))) { goto B1547; }
$l7 = (namespace\__loadI64($l5 + 48));
goto B1546;
B1547:
$l7 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
B1546:
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
if ((($l7 === 0))) { goto B1466; }
if (((($l13 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B1465; }
$l1 = (($l11 < -6917529027641081856)) ? (($l5 + 680) & 0xFFFFFFFF) : $l9;
if ((($l7 === $l13))) { goto B1563; }
$t412 = namespace\__loadI328S((($l1 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t412 >= 0x80000000 ? $t412 - 0x100000000 : $t412) <= namespace\__s32(4294967231)))) { goto B1464; }
B1563:
namespace\__storeI64($l5 + 616, -5764607523034234880);
namespace\__storeI32($l5 + 604, 0);
namespace\__storeI32($l5 + 600, $l1);
namespace\__storeI64($l5 + 608, $l7);
F2467::run(($l5 + 624) & 0xFFFFFFFF, ($l5 + 600) & 0xFFFFFFFF);
$l14 = (namespace\__loadI328U($l5 + 624));
$l7 = ($l14) ? $l7 : 0;
$l1 = ($l7 & 0xFFFFFFFF);
$t415 = namespace\__loadI32($l5 + 680);
$l8 = (namespace\__loadI64($l5 + 696));
$l9 = (int)(($l8 < -6917529027641081856));
$l2 = ($l9) ? (($l5 + 680) & 0xFFFFFFFF) : $t415;
$t417 = namespace\__loadI64($l5 + 688);
$l8 = ($l9) ? (((($l8 >> 56) & 255)) & 31) : $t417;
if ((($l8 === $l7))) { goto B1584; }
$t419 = namespace\__loadI328S((($l2 + $l1) & 0xFFFFFFFF));
if (((($t419 >= 0x80000000 ? $t419 - 0x100000000 : $t419) <= namespace\__s32(4294967231)))) { goto B1463; }
B1584:
namespace\__storeI64($l5 + 592, -5764607523034234880);
namespace\__storeI32($l5 + 580, 0);
namespace\__storeI64($l5 + 584, (\is_int($v64 = $l8 - $l7) ? $v64 : namespace\__sub64($l8, $l7)));
namespace\__storeI32($l5 + 576, ($l2 + $l1) & 0xFFFFFFFF);
$t421 = namespace\__loadI32($l0 + 474);
$l7 = (F2054::run(($l5 + 576) & 0xFFFFFFFF, $t421));
if ((((namespace\__loadI64($l5 + 696)) < 1))) { goto B1600; }
namespace\f64(($l5 + 680) & 0xFFFFFFFF);
B1600:
$l8 = $l7 & 255;
$l1 = (((($l7 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
if (($l14)) { goto B1609; }
if (((((int)(($l8 === 0))) === 0))) { goto B1608; }
$l15 = 1;
$l1 = 0;
goto B1459;
B1609:
$l1 = (($l8 === 0)) ? 0 : $l1;
B1608:
$l10 = $l14 ^ 1;
$t427 = namespace\__loadI64($l5 + 648);
$l7 = ($l14) ? $t427 : 0;
$t428 = namespace\__loadI64($l5 + 640);
$l8 = ($l14) ? $t428 : 0;
$l9 = 0;
$t429 = namespace\__loadI32($l5 + 636);
$l2 = ($l14) ? $t429 : 0;
$t430 = namespace\__loadI32($l5 + 632);
$l14 = ($l14) ? $t430 : 1097352;
goto B1460;
B1467:
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B24; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
goto B24;
B1466:
namespace\f45(996565143, 35);
namespace\__trap();
B1465:
namespace\f48(996565143, 47);
namespace\__trap();
B1464:
namespace\f52(996565143, 47);
namespace\__trap();
B1463:
namespace\f52(996565143, 56);
namespace\__trap();
B1462:
$l7 = 0;
$l1 = 0;
$l10 = 1;
goto B1460;
B1461:
$l2 = 0;
$l7 = 0;
$l1 = 0;
$l9 = 0;
$l10 = 0;
B1460:
$l15 = 0;
B1459:
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B1663; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
B1663:
if (($l15)) { goto B24; }
B1440:
if ((($l6 !== 3))) { goto B1672; }
namespace\f64(($l0 + 48) & 0xFFFFFFFF);
namespace\__storeI328($l0 + 77, $l9);
namespace\__storeI328($l0 + 76, $l10);
namespace\__storeI32($l0 + 72, $l1);
namespace\__storeI64($l0 + 64, $l7);
namespace\__storeI64($l0 + 56, $l8);
namespace\__storeI32($l0 + 52, $l2);
namespace\__storeI32($l0 + 48, $l14);
namespace\__storeI3216($l0 + 78, (namespace\__loadI3216U($l5 + 494)));
goto B24;
B1672:
namespace\f64(($l0 + 80) & 0xFFFFFFFF);
namespace\__storeI328($l0 + 109, $l9);
namespace\__storeI328($l0 + 108, $l10);
namespace\__storeI32($l0 + 104, $l1);
namespace\__storeI64($l0 + 96, $l7);
namespace\__storeI64($l0 + 88, $l8);
namespace\__storeI32($l0 + 84, $l2);
namespace\__storeI32($l0 + 80, $l14);
namespace\__storeI3216($l0 + 110, (namespace\__loadI3216U($l5 + 494)));
goto B24;
B118:
$l7 = 4607182418800017408;
if ((((namespace\__loadI64($l5 + 568)) < 1))) { goto B116; }
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
goto B116;
B117:
namespace\f64(($l5 + 552) & 0xFFFFFFFF);
if ((($l8 !== 1))) { goto B24; }
if ((($l6 === 11))) { goto B115; }
B116:
if ((($l6 !== 12))) { goto B114; }
namespace\__storeI64($l0 + 424, $l7);
goto B24;
B115:
namespace\__storeI64($l0 + 416, $l7);
goto B24;
B114:
namespace\__storeI64($l0 + 432, $l7);
goto B24;
B113:
if ((((namespace\__loadI328U($l5 + 496)) === 0))) { goto B24; }
B112:
$l1 = ($l5 + 504) & 0xFFFFFFFF;
$t446 = ($l6 + 4294967270) & 0xFFFFFFFF;
if ($t446 === 0) { goto B1734; } elseif ($t446 === 1) { goto B1729; } elseif ($t446 === 2) { goto B1729; } elseif ($t446 === 3) { goto B1728; } elseif ($t446 === 4) { goto B1733; } elseif ($t446 === 5) { goto B1732; } elseif ($t446 === 6) { goto B1731; } elseif ($t446 === 7) { goto B1730; } else { goto B1729; }
B1734:
$l6 = ($l0 + 208) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 224)) < 1))) { goto B1739; }
namespace\f64($l6);
B1739:
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l6, (namespace\__loadI64($l1)));
goto B24;
B1733:
$l6 = ($l0 + 280) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 296)) < 1))) { goto B1754; }
namespace\f64($l6);
B1754:
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l6, (namespace\__loadI64($l1)));
goto B24;
B1732:
$l6 = ($l0 + 304) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 320)) < 1))) { goto B1769; }
namespace\f64($l6);
B1769:
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l6, (namespace\__loadI64($l1)));
goto B24;
B1731:
$l6 = ($l0 + 328) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 344)) < 1))) { goto B1784; }
namespace\f64($l6);
B1784:
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l6, (namespace\__loadI64($l1)));
goto B24;
B1730:
$l6 = ($l0 + 232) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 248)) < 1))) { goto B1799; }
namespace\f64($l6);
B1799:
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l6, (namespace\__loadI64($l1)));
goto B24;
B1729:
$l6 = ($l0 + 256) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 272)) < 1))) { goto B1814; }
namespace\f64($l6);
B1814:
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l6, (namespace\__loadI64($l1)));
goto B24;
B1728:
$l7 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l5 + 384, $l7);
namespace\__storeI64($l5 + 376, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l5 + 368, (namespace\__loadI64($l1)));
if ((($l7 > 0))) { goto B1836; }
if ((($l7 !== -5764607523034234880))) { goto B1835; }
B1836:
namespace\f73(($l5 + 368) & 0xFFFFFFFF);
B1835:
$l6 = ($l0 + 280) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 296)) < 1))) { goto B1845; }
namespace\f64($l6);
B1845:
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l5 + 384)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l5 + 376)));
namespace\__storeI64($l6, (namespace\__loadI64($l5 + 368)));
namespace\__storeI64($l5 + 344, (namespace\__loadI64($l1)));
namespace\__storeI64($l5 + 352, (namespace\__loadI64($l1 + 8)));
$l7 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l5 + 360, $l7);
if ((($l7 > 0))) { goto B1865; }
if ((($l7 !== -5764607523034234880))) { goto B1864; }
B1865:
namespace\f73(($l5 + 344) & 0xFFFFFFFF);
B1864:
$l6 = ($l0 + 304) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 320)) < 1))) { goto B1874; }
namespace\f64($l6);
B1874:
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l5 + 360)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l5 + 352)));
namespace\__storeI64($l6, (namespace\__loadI64($l5 + 344)));
$l6 = ($l0 + 328) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 344)) < 1))) { goto B1887; }
namespace\f64($l6);
B1887:
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l6, (namespace\__loadI64($l1)));
B24:
$__bloodpdfEngineG0 = ($l5 + 704) & 0xFFFFFFFF;
}
}
