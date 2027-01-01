<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1929 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l38 = 0.0;
$l39 = 0.0;
$l40 = 0.0;
$l41 = 0.0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0.0;
$l51 = 0.0;
$l52 = 0.0;
$l53 = 0.0;
$l54 = 0.0;
$l55 = 0.0;
$l56 = 0;
$l57 = 0;
$l58 = 0;
$l59 = 0;
$l60 = 0.0;
$l61 = 0.0;
$l62 = 0.0;
$l63 = 0.0;
$l64 = 0.0;
$l65 = 0;
$l66 = 0.0;
$l67 = 0.0;
$l68 = 0.0;
$l69 = 0.0;
$l70 = 0.0;
$l71 = 0.0;
$l72 = 0;
$l73 = 0.0;
$l74 = 0;
$l11 = ($__bloodpdfEngineG0 - 1968) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
$l12 = ((int)(($l2 === 4294967295))) | ((int)(!(($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))));
$l13 = $l12 | $l10;
$l14 = ($l1 + 760) & 0xFFFFFFFF;
$l15 = ($l6 + 32) & 0xFFFFFFFF;
$l16 = ($l6 + 64) & 0xFFFFFFFF;
$l17 = ($l1 + 3109) & 0xFFFFFFFF;
$l18 = ($l1 + 3110) & 0xFFFFFFFF;
$l19 = ($l1 + 1232) & 0xFFFFFFFF;
$l20 = ($l1 + 1080) & 0xFFFFFFFF;
$l21 = ($l1 + 1016) & 0xFFFFFFFF;
$l22 = ($l1 + 176) & 0xFFFFFFFF;
$l23 = ($l1 + 600) & 0xFFFFFFFF;
$l24 = ($l1 + 2504) & 0xFFFFFFFF;
if (($addr = $l1 + 2536) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l25 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l26 = (\is_int($v64 = $l25 + 1) ? $v64 : namespace\__add64($l25, 1));
$l27 = ($l3 + ((($l2 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l28 = ((($l11 + 664) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l29 = ((($l11 + 64) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l30 = ((($l11 + 216) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
$l31 = ((($l11 + 1640) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l32 = ((($l11 + 280) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
$l33 = ((($l11 + 1704) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l34 = ((($l11 + 344) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
$l35 = ((($l11 + 1864) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l36 = ((($l11 + 1584) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l37 = ((($l11 + 1536) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l38 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l39 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l40 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l41 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
$l3 = ((($l11 + 1368) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l42 = ($l1 + 3034) & 0xFFFFFFFF;
$l43 = ($l1 + 1840) & 0xFFFFFFFF;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === $l26))) { goto B104; }
$l44 = (\is_int($v64 = $l25 - $l4) ? $v64 : namespace\__sub64($l25, $l4));
$l6 = (int)(($l25 === $l4));
if ((($l6 === 0))) { goto B108; }
namespace\__storeI32($l11 + 1948, 0);
if (($addr = $l1 + 2520) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l45 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l2 = (int)(($l45 === 0));
namespace\__storeI64($l11 + 1960, ($l2) ? 0 : -5764607523034234880);
if (($addr = $l1 + 2504) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l46 = (int)(($l45 < -6917529027641081856));
namespace\__storeI32($l11 + 1944, ($l46) ? $l24 : $t8);
if (($addr = $l1 + 2512) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
namespace\__storeI64($l11 + 1952, ($l46) ? (((($l45 >> 56) & 255)) & 31) : $t9);
if (($l2)) { goto B125; }
namespace\f73(($l11 + 1944) & 0xFFFFFFFF);
B125:
namespace\__copy($__bloodpdfEngineM, ($l11 + 888) & 0xFFFFFFFF, $l23, 80);
if (($addr = $l11 + 888) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 1))) { goto B131; }
F1930::run(($l11 + 888) & 0xFFFFFFFF);
B131:
namespace\__copy($__bloodpdfEngineM, ($l11 + 1864) & 0xFFFFFFFF, ($l11 + 888) & 0xFFFFFFFF, 80);
namespace\__copy($__bloodpdfEngineM, ($l11 + 728) & 0xFFFFFFFF, $l22, 160);
if (($addr = $l11 + 728) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 1))) { goto B140; }
F1931::run(($l11 + 728) & 0xFFFFFFFF);
B140:
namespace\__copy($__bloodpdfEngineM, ($l11 + 1704) & 0xFFFFFFFF, ($l11 + 728) & 0xFFFFFFFF, 160);
namespace\__copy($__bloodpdfEngineM, ($l11 + 664) & 0xFFFFFFFF, $l21, 64);
if (($addr = $l11 + 664) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) === 1))) { goto B102; }
goto B101;
B108:
$l45 = (\is_int($v64 = $l44 + -1) ? $v64 : namespace\__add64($l44, -1));
if (((($l45 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN)))) { goto B103; }
namespace\f48(165882213, 32);
namespace\__trap();
B104:
$__bloodpdfEngineG0 = ($l11 + 1968) & 0xFFFFFFFF;
return;
B103:
namespace\__storeI32($l11 + 1948, 0);
$l2 = ((namespace\__loadI32($l1 + 2528)) + (namespace\__mul32((($l45 & 0xFFFFFFFF)), 440))) & 0xFFFFFFFF;
$l45 = (namespace\__loadI64((($l2 + 424) & 0xFFFFFFFF)));
$l46 = (int)(($l45 === 0));
namespace\__storeI64($l11 + 1960, ($l46) ? 0 : -5764607523034234880);
$l47 = ($l2 + 408) & 0xFFFFFFFF;
$t20 = namespace\__loadI32($l47);
$t21 = $l47;
$l47 = (int)(($l45 < -6917529027641081856));
namespace\__storeI32($l11 + 1944, ($l47) ? $t21 : $t20);
$t22 = namespace\__loadI64((($l2 + 416) & 0xFFFFFFFF));
namespace\__storeI64($l11 + 1952, ($l47) ? (((($l45 >> 56) & 255)) & 31) : $t22);
if (($l46)) { goto B178; }
namespace\f73(($l11 + 1944) & 0xFFFFFFFF);
B178:
namespace\__copy($__bloodpdfEngineM, ($l11 + 888) & 0xFFFFFFFF, ($l2 + 160) & 0xFFFFFFFF, 80);
if ((((namespace\__loadI328U($l11 + 888)) !== 1))) { goto B184; }
F1930::run(($l11 + 888) & 0xFFFFFFFF);
B184:
namespace\__copy($__bloodpdfEngineM, ($l11 + 1864) & 0xFFFFFFFF, ($l11 + 888) & 0xFFFFFFFF, 80);
namespace\__copy($__bloodpdfEngineM, ($l11 + 728) & 0xFFFFFFFF, $l2, 160);
if ((((namespace\__loadI328U($l11 + 728)) !== 1))) { goto B192; }
F1931::run(($l11 + 728) & 0xFFFFFFFF);
B192:
namespace\__copy($__bloodpdfEngineM, ($l11 + 1704) & 0xFFFFFFFF, ($l11 + 728) & 0xFFFFFFFF, 160);
namespace\__copy($__bloodpdfEngineM, ($l11 + 664) & 0xFFFFFFFF, ($l2 + 240) & 0xFFFFFFFF, 64);
if ((((namespace\__loadI328U($l11 + 664)) !== 1))) { goto B101; }
B102:
F1932::run(($l11 + 664) & 0xFFFFFFFF);
B101:
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
namespace\__copy($__bloodpdfEngineM, ($l11 + 1640) & 0xFFFFFFFF, ($l11 + 664) & 0xFFFFFFFF, 64);
if (($addr = $l11 + 1960) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l45 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l11 + 1952) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = (($l45 < -6917529027641081856)) ? (((($l45 >> 56) & 255)) & 31) : $t31;
if ((($l48 !== 0))) { goto B208; }
if (($addr = $l11 + 1864) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])) & 255)) { goto B208; }
if (($addr = $l11 + 1704) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])) & 255)) { goto B208; }
if (($addr = $l11 + 664) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])) & 255)) { goto B208; }
if (($addr = $l11 + 1640) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 1))) { goto B229; }
F545::run(($l11 + 664) & 0xFFFFFFFF);
B229:
if ((($l45 < 1))) { continue 1; }
namespace\f64(($l11 + 1944) & 0xFFFFFFFF);
continue 1;
B208:
if (($l6)) { goto B243; }
$l49 = (\is_int($v64 = $l44 + -1) ? $v64 : namespace\__add64($l44, -1));
if ((!(($l49 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN)))) { goto B241; }
$l2 = ((namespace\__loadI32($l1 + 2528)) + (namespace\__mul32((($l49 & 0xFFFFFFFF)), 440))) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l11 + 1584) & 0xFFFFFFFF, ($l2 + 304) & 0xFFFFFFFF, 56);
namespace\__copy($__bloodpdfEngineM, ($l11 + 1536) & 0xFFFFFFFF, ($l2 + 360) & 0xFFFFFFFF, 48);
namespace\__storeI328($l11 + 1534, (namespace\__loadI328U((($l2 + 434) & 0xFFFFFFFF))));
namespace\__storeI3216($l11 + 1532, (namespace\__loadI3216U((($l2 + 432) & 0xFFFFFFFF))));
$l6 = ($l2 + 436) & 0xFFFFFFFF;
$l2 = ($l2 + 435) & 0xFFFFFFFF;
goto B242;
B243:
namespace\__copy($__bloodpdfEngineM, ($l11 + 1584) & 0xFFFFFFFF, $l20, 56);
namespace\__copy($__bloodpdfEngineM, ($l11 + 1536) & 0xFFFFFFFF, $l19, 48);
namespace\__storeI328($l11 + 1534, (namespace\__loadI328U($l42)));
namespace\__storeI3216($l11 + 1532, (namespace\__loadI3216U($l1 + 3032)));
$l2 = $l18;
$l6 = $l17;
B242:
$l6 = (namespace\__loadI328U($l6));
$l46 = (namespace\__loadI328U($l2));
$l50 = $l38;
$l51 = $l39;
$l52 = $l40;
$l53 = $l41;
$l47 = $l13 & 1;
if (($l47)) { goto B278; }
$l54 = (namespace\__loadF64($l27 + 600));
$l55 = (namespace\__loadF64($l27 + 584));
$l2 = (int)(($l55 > (0.5)));
if (($l2)) { goto B284; }
$l50 = $l38;
$l51 = $l39;
$l52 = $l40;
$l53 = $l41;
if (((((int)(($l54 > (0.5)))) === 0))) { goto B278; }
B284:
$l53 = $l41;
$l56 = (int)(($l54 > (0.5)));
if ((($l56 === 0))) { goto B298; }
$t57 = namespace\__loadF64($l27 + 592);
$l53 = $l41 - $t57;
B298:
$l50 = $l38;
$l52 = $l40;
if ((($l2 === 0))) { goto B307; }
$t59 = namespace\__loadF64($l27 + 576);
$l52 = $l40 - $t59;
$l50 = $l55;
B307:
$l51 = ($l56) ? $l54 : $l39;
B278:
namespace\__storeF64($l11 + 1520, $l50);
namespace\__storeF64($l11 + 1512, $l51);
namespace\__storeF64($l11 + 1504, $l52);
namespace\__storeF64($l11 + 1496, $l53);
$l2 = $l10 & 1;
if (($l2)) { goto B325; }
$t61 = $l46;
if ($t61 === 0) { goto B330; } elseif ($t61 === 1) { goto B332; } elseif ($t61 === 2) { goto B331; } else { goto B330; }
B332:
F1556::run(($l11 + 632) & 0xFFFFFFFF, ($l11 + 1496) & 0xFFFFFFFF, $l16);
goto B329;
B331:
F1556::run(($l11 + 600) & 0xFFFFFFFF, ($l11 + 1496) & 0xFFFFFFFF, $l16);
F1556::run(($l11 + 632) & 0xFFFFFFFF, ($l11 + 600) & 0xFFFFFFFF, $l15);
goto B329;
B330:
namespace\__storeI64($l11 + 656, (namespace\__loadI64($l11 + 1520)));
namespace\__storeI64($l11 + 648, (namespace\__loadI64($l11 + 1512)));
namespace\__storeI64($l11 + 640, (namespace\__loadI64($l11 + 1504)));
namespace\__storeI64($l11 + 632, (namespace\__loadI64($l11 + 1496)));
B329:
namespace\__storeI64($l11 + 1488, (namespace\__loadI64($l11 + 656)));
namespace\__storeI64($l11 + 1480, (namespace\__loadI64($l11 + 648)));
namespace\__storeI64($l11 + 1472, (namespace\__loadI64($l11 + 640)));
namespace\__storeI64($l11 + 1464, (namespace\__loadI64($l11 + 632)));
$t70 = $l6;
if ($t70 === 0) { goto B323; } elseif ($t70 === 1) { goto B322; } elseif ($t70 === 2) { goto B321; } elseif ($t70 === 3) { goto B324; } else { goto B323; }
B325:
$l49 = (namespace\__loadI64($l5 + 24));
namespace\__storeI64($l11 + 656, $l49);
$l57 = (namespace\__loadI64($l5 + 16));
namespace\__storeI64($l11 + 648, $l57);
$l58 = (namespace\__loadI64($l5 + 8));
namespace\__storeI64($l11 + 640, $l58);
$l59 = (namespace\__loadI64($l5));
namespace\__storeI64($l11 + 632, $l59);
namespace\__storeI64($l11 + 1464, $l59);
namespace\__storeI64($l11 + 1472, $l58);
namespace\__storeI64($l11 + 1480, $l57);
namespace\__storeI64($l11 + 1488, $l49);
B324:
namespace\__storeI64($l11 + 1392, (namespace\__loadI64($l8 + 24)));
namespace\__storeI64($l11 + 1384, (namespace\__loadI64($l8 + 16)));
namespace\__storeI64($l11 + 1376, (namespace\__loadI64($l8 + 8)));
namespace\__storeI64($l11 + 1368, (namespace\__loadI64($l8)));
namespace\__copy($__bloodpdfEngineM, $l3, $l9, 64);
goto B320;
B323:
namespace\__storeI64($l11 + 1392, (namespace\__loadI64($l8 + 24)));
namespace\__storeI64($l11 + 1384, (namespace\__loadI64($l8 + 16)));
namespace\__storeI64($l11 + 1376, (namespace\__loadI64($l8 + 8)));
namespace\__storeI64($l11 + 1368, (namespace\__loadI64($l8)));
namespace\__copy($__bloodpdfEngineM, $l3, $l9, 64);
goto B320;
B322:
F1556::run(($l11 + 568) & 0xFFFFFFFF, $l5, $l16);
F1553::run(($l11 + 1368) & 0xFFFFFFFF, ($l11 + 568) & 0xFFFFFFFF);
F1407::run($l3, $l7, $l16);
goto B320;
B321:
F1556::run(($l11 + 536) & 0xFFFFFFFF, $l5, $l16);
F1556::run(($l11 + 504) & 0xFFFFFFFF, ($l11 + 536) & 0xFFFFFFFF, $l15);
F1553::run(($l11 + 1368) & 0xFFFFFFFF, ($l11 + 504) & 0xFFFFFFFF);
F1407::run(($l11 + 440) & 0xFFFFFFFF, $l7, $l16);
F1407::run($l3, ($l11 + 440) & 0xFFFFFFFF, $l15);
B320:
$l52 = (namespace\__loadF64($l11 + 1392));
$l51 = (namespace\__loadF64($l11 + 1376));
$l53 = (namespace\__loadF64($l11 + 1368));
$l50 = (namespace\__loadF64($l11 + 1384));
namespace\__copy($__bloodpdfEngineM, ($l11 + 1304) & 0xFFFFFFFF, $l3, 64);
if ((($l50 <= (0.0)))) { goto B425; }
if ((($l52 <= (0.0)))) { goto B425; }
if (($l12)) { goto B424; }
$l54 = $l53;
$l55 = $l51;
$l60 = $l50;
$l61 = $l52;
if (($l2)) { goto B422; }
$l54 = $l53;
$l55 = $l51;
$l60 = $l50;
$l61 = $l52;
if (($l6)) { goto B422; }
$l54 = $l53;
$l55 = $l51;
$l60 = $l50;
$l61 = $l52;
$t92 = namespace\__loadF64($l27 + 624);
$t93 = namespace\__loadF64($l27 + 616);
if (((((int)(($t92 > $t93))) === 0))) { goto B423; }
goto B422;
B425:
if ((((namespace\__loadI328U($l11 + 1640)) !== 1))) { goto B454; }
F545::run(($l11 + 664) & 0xFFFFFFFF);
B454:
if ((((namespace\__loadI328U($l11 + 1704)) !== 1))) { goto B460; }
F138::run(($l11 + 1704) & 0xFFFFFFFF);
B460:
if ((((namespace\__loadI328U($l11 + 1864)) !== 1))) { goto B466; }
F137::run(($l11 + 1864) & 0xFFFFFFFF);
B466:
if ((($l45 < 1))) { continue 1; }
namespace\f64(($l11 + 1944) & 0xFFFFFFFF);
continue 1;
B424:
$l54 = $l53;
$l55 = $l51;
$l60 = $l50;
$l61 = $l52;
if (($l2)) { goto B422; }
$l54 = $l53;
$l55 = $l51;
$l60 = $l50;
$l61 = $l52;
if (($l6)) { goto B422; }
B423:
$l54 = $l53;
$l55 = $l51;
$l60 = $l50;
$l61 = $l52;
if (((namespace\__loadI328U($l1 + 3079)))) { goto B422; }
F1556::run(($l11 + 408) & 0xFFFFFFFF, $l5, $l16);
F1553::run(($l11 + 64) & 0xFFFFFFFF, ($l11 + 408) & 0xFFFFFFFF);
$l61 = (namespace\__loadF64($l11 + 64));
$l54 = $l53;
if ((((namespace\__loadI328U($l1 + 2756)) !== 2))) { goto B502; }
$l54 = $l53;
if ((((namespace\__loadI328U($l1 + 2755)) !== 255))) { goto B502; }
$l54 = $l53;
if ((($l53 > $l61))) { goto B502; }
$l54 = $l53;
if ((($l61 != $l61))) { goto B502; }
$l54 = $l61;
if ((($l53 != $l61))) { goto B502; }
$l54 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l61))[1]) & (\unpack('q', \pack('e', $l53))[1]))))[1];
B502:
$l62 = (namespace\__loadF64($l11 + 88));
$l63 = (namespace\__loadF64($l11 + 80));
$l64 = (namespace\__loadF64($l11 + 72));
$l55 = $l51;
if ((((namespace\__loadI328U($l1 + 2708)) !== 2))) { goto B528; }
$l55 = $l51;
if ((((namespace\__loadI328U($l1 + 2707)) !== 255))) { goto B528; }
$l55 = $l51;
if ((($l51 > $l64))) { goto B528; }
$l55 = $l51;
if ((($l64 != $l64))) { goto B528; }
$l55 = $l64;
if ((($l51 != $l64))) { goto B528; }
$l55 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l64))[1]) & (\unpack('q', \pack('e', $l51))[1]))))[1];
B528:
$l60 = $l53 + $l50;
if ((((namespace\__loadI328U($l1 + 2724)) !== 2))) { goto B548; }
if ((((namespace\__loadI328U($l1 + 2723)) !== 255))) { goto B548; }
$l61 = $l61 + $l63;
if ((($l60 < $l61))) { goto B548; }
if ((($l61 != $l61))) { goto B548; }
if ((($l60 == $l61))) { goto B560; }
$l60 = $l61;
goto B548;
B560:
$l60 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l61))[1]) | (\unpack('q', \pack('e', $l60))[1]))))[1];
B548:
$l61 = $l51 + $l52;
if ((((namespace\__loadI328U($l1 + 2740)) !== 2))) { goto B569; }
if ((((namespace\__loadI328U($l1 + 2739)) !== 255))) { goto B569; }
$l64 = $l64 + $l62;
if ((($l61 < $l64))) { goto B569; }
if ((($l64 != $l64))) { goto B569; }
if ((($l61 == $l64))) { goto B581; }
$l61 = $l64;
goto B569;
B581:
$l61 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l64))[1]) | (\unpack('q', \pack('e', $l61))[1]))))[1];
B569:
$l61 = $l61 - $l55;
$l60 = $l60 - $l54;
B422:
F1549::run(($l11 + 1302) & 0xFFFFFFFF, ($l11 + 1532) & 0xFFFFFFFF);
$l46 = (namespace\__loadI328U($l11 + 1303));
$l56 = (namespace\__loadI328U($l11 + 1302));
$l49 = (namespace\__loadI64($l43));
if (((((int)(($l49 === 0))) === 0))) { goto B598; }
$l65 = 0;
goto B597;
B598:
$l65 = (namespace\__loadI328U((((namespace\__loadI32($l1 + 1832)) + (((namespace\__remu64($l44, $l49)) & 0xFFFFFFFF))) & 0xFFFFFFFF)));
B597:
if ((($l45 < 1))) { goto B610; }
namespace\f64(($l11 + 1944) & 0xFFFFFFFF);
B610:
if ((($l48 === 0))) { goto B617; }
if ((((namespace\__loadI328U($l11 + 1640)) !== 1))) { goto B620; }
F545::run(($l11 + 664) & 0xFFFFFFFF);
B620:
if ((((namespace\__loadI328U($l11 + 1704)) !== 1))) { goto B626; }
F138::run(($l11 + 1704) & 0xFFFFFFFF);
B626:
if ((((namespace\__loadI328U($l11 + 1864)) !== 1))) { goto B632; }
F137::run(($l11 + 1864) & 0xFFFFFFFF);
B632:
if (($l12)) { continue 1; }
$t153 = namespace\__loadI64($l27 + 224);
if ((!(($l44 ^ \PHP_INT_MIN) < ($t153 ^ \PHP_INT_MIN)))) { continue 1; }
$t155 = namespace\__loadI64($l27 + 200);
$l2 = (namespace\__loadI32((((namespace\__loadI32($l27 + 216)) + (((($l44 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l2 ^ \PHP_INT_MIN) < ($t155 ^ \PHP_INT_MIN)))) { continue 1; }
$l6 = ((namespace\__loadI32($l27 + 192)) + ((($l2 * 48) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l50 = (namespace\__loadF64($l6 + 24));
if ((($l50 <= (0.0)))) { continue 1; }
$l52 = (namespace\__loadF64($l6 + 32));
if ((($l52 <= (0.0)))) { continue 1; }
$l51 = (namespace\__loadF64($l11 + 1480));
$l63 = (namespace\__loadF64($l11 + 1488));
F1548::run(($l11 + 48) & 0xFFFFFFFF, ($l11 + 1532) & 0xFFFFFFFF, ($l11 + 1584) & 0xFFFFFFFF, $l51, $l63, $l50, $l52);
$l52 = (namespace\__loadF64($l11 + 56));
$l53 = (namespace\__loadF64($l11 + 48));
if (((((int)(($l53 >= (0.01)))) === 0))) { continue 1; }
if (((((int)(($l52 >= (0.01)))) === 0))) { continue 1; }
$t170 = namespace\__loadF64($l11 + 1464);
F1550::run(($l11 + 1272) & 0xFFFFFFFF, $l56, $t170, $l51, $l54, $l53, ($l11 + 1536) & 0xFFFFFFFF);
$l47 = (namespace\__loadI328U($l11 + 1288));
$l64 = (namespace\__loadF64($l11 + 1280));
$l62 = (namespace\__loadF64($l11 + 1272));
$t174 = namespace\__loadF64($l11 + 1472);
F1550::run(($l11 + 1248) & 0xFFFFFFFF, $l46, $t174, $l63, $l55, $l52, $l37);
if (((($l53 + $l62) <= ($l54 + (0.01))))) { continue 1; }
$l51 = (namespace\__loadF64($l11 + 1248));
if (((($l52 + $l51) <= ($l55 + (0.01))))) { continue 1; }
$l54 = ($l54 + $l60) + (-0.01);
if ((($l62 >= $l54))) { continue 1; }
$l55 = ($l55 + $l61) + (-0.01);
if ((($l51 >= $l55))) { continue 1; }
$l56 = (namespace\__loadI328U($l11 + 1264));
$l60 = (namespace\__loadF64($l11 + 1256));
if (((($l65 & 255) === 0))) { goto B698; }
$l2 = (namespace\f255($l0, 624, 331764427));
namespace\__storeI328($l2 + 16, $l65);
namespace\__storeI64($l2 + 8, 4607182418800017408);
namespace\__storeI328($l2, 7);
$t184 = namespace\__loadI64($l0 + 8);
namespace\__storeI64($l0 + 8, (\is_int($v64 = $t184 + 1) ? $v64 : namespace\__add64($t184, 1)));
B698:
F975::run($l0, ($l11 + 1368) & 0xFFFFFFFF, $l3);
$l2 = 0;
$l46 = $l47 & 1;
$l47 = $l56 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l51 < $l55))) === 0))) { goto B616; }
if ((($l2 > 255))) { goto B616; }
$l50 = $l62;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l50 < $l54))) === 0))) { goto B720; }
if ((($l2 > 255))) { goto B720; }
F1551::run($l0, $l6, ($l11 + 1464) & 0xFFFFFFFF, $l50, $l51, $l53, $l52);
if ((($l46 === 0))) { goto B728; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l50 = $l64 + $l50;
continue 1;
B728:
break;
}
$l2 = ($l2 + 1) & 0xFFFFFFFF;
B720:
if ((($l47 === 0))) { goto B616; }
$l51 = $l60 + $l51;
continue 1;
}
B617:
if (($l2)) { goto B746; }
F1553::run(($l11 + 1216) & 0xFFFFFFFF, ($l11 + 1464) & 0xFFFFFFFF);
goto B745;
B746:
namespace\__storeI64($l11 + 1240, (namespace\__loadI64($l11 + 1488)));
namespace\__storeI64($l11 + 1232, (namespace\__loadI64($l11 + 1480)));
namespace\__storeI64($l11 + 1224, (namespace\__loadI64($l11 + 1472)));
namespace\__storeI64($l11 + 1216, (namespace\__loadI64($l11 + 1464)));
B745:
$l62 = (namespace\__loadF64($l11 + 1232));
$l2 = (namespace\__loadI328U($l11 + 1632));
if ((($l2 !== 3))) { goto B765; }
namespace\f552(($l11 + 32) & 0xFFFFFFFF, ($l11 + 1584) & 0xFFFFFFFF, $l62);
$l66 = (namespace\__loadF64($l11 + 1240));
namespace\f552(($l11 + 16) & 0xFFFFFFFF, $l36, $l66);
$t200 = namespace\__loadF64($l11 + 40);
$l64 = (((namespace\__loadI64($l11 + 32)) === 0)) ? $l62 : $t200;
if ((((namespace\__loadI64($l11 + 16)) === 0))) { goto B764; }
$t204 = namespace\__loadI64($l11 + 24);
$l63 = \unpack('e', \pack('q', $t204))[1];
goto B763;
B765:
$l66 = (namespace\__loadF64($l11 + 1240));
$l64 = $l62;
B764:
$l63 = $l66;
B763:
if ((($l64 <= (0.0)))) { goto B793; }
if ((($l63 <= (0.0)))) { goto B793; }
F1548::run($l11, ($l11 + 1532) & 0xFFFFFFFF, ($l11 + 1584) & 0xFFFFFFFF, $l62, $l66, $l64, $l63);
$l64 = (namespace\__loadF64($l11));
if (((((int)(($l64 >= (0.01)))) === 0))) { goto B792; }
$l63 = (namespace\__loadF64($l11 + 8));
if (((((int)(($l63 >= (0.01)))) === 0))) { goto B792; }
$l67 = (F1922::run(($l11 + 1536) & 0xFFFFFFFF, $l62 - $l64));
$t213 = F1922::run($l37, $l66 - $l63);
$l68 = (namespace\__loadF64($l11 + 1224));
$l69 = $t213 + $l68;
$l70 = (namespace\__loadF64($l11 + 1216));
$l71 = $l67 + $l70;
if (((((int)(((\abs(($l71 - $l53))) < (0.01)))) === 0))) { goto B790; }
if (((((int)(((\abs(($l69 - $l51))) < (0.01)))) === 0))) { goto B790; }
if (((((int)(((\abs(($l64 - $l50))) < (0.01)))) === 0))) { goto B790; }
if (((((int)(((\abs(($l63 - $l52))) < (0.01)))) === 0))) { goto B790; }
if (((($l65 & 255) === 0))) { goto B824; }
$l2 = (namespace\f255($l0, 624, 331764427));
namespace\__storeI328($l2 + 16, $l65);
namespace\__storeI64($l2 + 8, 4607182418800017408);
namespace\__storeI328($l2, 7);
$t222 = namespace\__loadI64($l0 + 8);
namespace\__storeI64($l0 + 8, (\is_int($v64 = $t222 + 1) ? $v64 : namespace\__add64($t222, 1)));
B824:
if ((((namespace\__loadI328U($l11 + 1864)) === 0))) { goto B791; }
if ((((namespace\__loadI328U($l11 + 1640)) !== 1))) { goto B838; }
F545::run(($l11 + 664) & 0xFFFFFFFF);
B838:
if ((((namespace\__loadI328U($l11 + 1704)) !== 1))) { goto B844; }
F138::run(($l11 + 1704) & 0xFFFFFFFF);
B844:
namespace\__copy($__bloodpdfEngineM, ($l11 + 64) & 0xFFFFFFFF, $l35, 72);
F1558::run(($l11 + 64) & 0xFFFFFFFF);
F137::run(($l11 + 1864) & 0xFFFFFFFF);
F1559::run($l0, ($l11 + 1368) & 0xFFFFFFFF, $l3, ($l11 + 64) & 0xFFFFFFFF);
goto B615;
B793:
if ((((namespace\__loadI328U($l11 + 1640)) !== 1))) { goto B856; }
F545::run(($l11 + 664) & 0xFFFFFFFF);
B856:
if ((((namespace\__loadI328U($l11 + 1704)) !== 1))) { goto B862; }
F138::run(($l11 + 1704) & 0xFFFFFFFF);
B862:
if ((((namespace\__loadI328U($l11 + 1864)) !== 1))) { continue 1; }
F137::run(($l11 + 1864) & 0xFFFFFFFF);
continue 1;
B792:
if ((((namespace\__loadI328U($l11 + 1640)) !== 1))) { goto B874; }
F545::run(($l11 + 664) & 0xFFFFFFFF);
B874:
if ((((namespace\__loadI328U($l11 + 1704)) !== 1))) { goto B880; }
F138::run(($l11 + 1704) & 0xFFFFFFFF);
B880:
if ((((namespace\__loadI328U($l11 + 1864)) !== 1))) { continue 1; }
F137::run(($l11 + 1864) & 0xFFFFFFFF);
continue 1;
B791:
$l2 = (namespace\__loadI328U($l11 + 1640));
if ((((namespace\__loadI328U($l11 + 1704)) === 0))) { goto B894; }
if (((($l2 & 255) !== 1))) { goto B898; }
F545::run(($l11 + 664) & 0xFFFFFFFF);
B898:
namespace\__copy($__bloodpdfEngineM, ($l11 + 64) & 0xFFFFFFFF, $l33, 152);
F1558::run($l29);
F138::run(($l11 + 1704) & 0xFFFFFFFF);
F1560::run($l0, ($l11 + 1368) & 0xFFFFFFFF, $l3, ($l11 + 64) & 0xFFFFFFFF);
goto B615;
B894:
if (((($l2 & 255) === 0))) { goto B615; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 64) & 0xFFFFFFFF, $l28, 56);
F1558::run(($l11 + 64) & 0xFFFFFFFF);
F545::run(($l11 + 664) & 0xFFFFFFFF);
F1923::run($l0, ($l11 + 1368) & 0xFFFFFFFF, $l3, ($l11 + 64) & 0xFFFFFFFF);
goto B615;
B790:
if (($l47)) { goto B918; }
if ((((namespace\__loadF64($l27 + 584)) > (0.5)))) { goto B922; }
if (((((int)(((namespace\__loadF64($l27 + 600)) > (0.5)))) === 0))) { goto B918; }
if ((($l2 !== 3))) { goto B921; }
goto B918;
B922:
if ((($l2 === 3))) { goto B918; }
B921:
$l72 = 0;
namespace\__storeI328($l11 + 1208, 0);
namespace\__storeF64($l11 + 1200, $l64);
namespace\__storeF64($l11 + 1192, $l71);
namespace\__storeI328($l11 + 1184, 0);
namespace\__storeF64($l11 + 1176, $l63);
namespace\__storeF64($l11 + 1168, $l69);
$l47 = 1;
$l73 = $l63;
$l52 = $l69;
$l74 = 0;
$l53 = $l64;
$l67 = $l71;
goto B917;
B918:
F1550::run(($l11 + 1192) & 0xFFFFFFFF, $l56, $l70, $l62, $l54, $l64, ($l11 + 1536) & 0xFFFFFFFF);
$l74 = (namespace\__loadI328U($l11 + 1208));
$l53 = (namespace\__loadF64($l11 + 1200));
$l67 = (namespace\__loadF64($l11 + 1192));
F1550::run(($l11 + 1168) & 0xFFFFFFFF, $l46, $l68, $l66, $l55, $l63, $l37);
$l47 = 0;
$l72 = (namespace\__loadI328U($l11 + 1184));
$l73 = (namespace\__loadF64($l11 + 1176));
$l52 = (namespace\__loadF64($l11 + 1168));
B917:
if (((($l64 + $l67) <= ($l54 + (0.01))))) { goto B970; }
if (((($l63 + $l52) <= ($l55 + (0.01))))) { goto B970; }
$l51 = ($l54 + $l60) + (-0.01);
if ((($l67 >= $l51))) { goto B970; }
$l54 = ($l55 + $l61) + (-0.01);
if ((($l52 >= $l54))) { goto B970; }
if (((($l65 & 255) === 0))) { goto B981; }
$l46 = (namespace\f255($l0, 624, 331764427));
namespace\__storeI328($l46 + 16, $l65);
namespace\__storeI64($l46 + 8, 4607182418800017408);
namespace\__storeI328($l46, 7);
$t265 = namespace\__loadI64($l0 + 8);
namespace\__storeI64($l0 + 8, (\is_int($v64 = $t265 + 1) ? $v64 : namespace\__add64($t265, 1)));
B981:
$l46 = (namespace\__loadI328U($l11 + 1864));
if (($l6)) { goto B967; }
if (((($l46 & 255) === 0))) { goto B967; }
if (((F1424::run(($l11 + 1304) & 0xFFFFFFFF)) & 1)) { goto B967; }
if ((($l2 === 3))) { goto B967; }
if (($l47)) { goto B1003; }
if (((((int)(((\abs(($l71 - $l70))) < (0.01)))) === 0))) { goto B967; }
if (((((int)(((\abs(($l69 - $l68))) < (0.01)))) === 0))) { goto B967; }
if (((((int)(((\abs(($l64 - $l62))) < (0.01)))) === 0))) { goto B967; }
if (((((int)(((\abs(($l63 - $l66))) < (0.01)))) === 0))) { goto B967; }
B1003:
if (((namespace\__loadI328U($l11 + 1936)))) { goto B967; }
if (((namespace\__loadI328U($l11 + 1937)) & 1)) { goto B967; }
if ((((namespace\__loadI328U($l11 + 1640)) !== 1))) { goto B1021; }
F545::run(($l11 + 664) & 0xFFFFFFFF);
B1021:
if ((((namespace\__loadI328U($l11 + 1704)) !== 1))) { goto B1027; }
F138::run(($l11 + 1704) & 0xFFFFFFFF);
B1027:
$l2 = (namespace\__loadI328U($l11 + 1938));
$l6 = ($l2 + 4294967295) & 0xFFFFFFFF;
if (((($l6 & 255) < 4))) { goto B969; }
$l50 = (namespace\__loadF64($l11 + 1896)) * (0.017453292519943295);
$l53 = (F220::run($l50));
$t289 = F219::run($l50);
$l50 = -$t289;
goto B968;
B970:
if ((((namespace\__loadI328U($l11 + 1640)) !== 1))) { goto B1046; }
F545::run(($l11 + 664) & 0xFFFFFFFF);
B1046:
if ((((namespace\__loadI328U($l11 + 1704)) !== 1))) { goto B1052; }
F138::run(($l11 + 1704) & 0xFFFFFFFF);
B1052:
if ((((namespace\__loadI328U($l11 + 1864)) !== 1))) { continue 1; }
F137::run(($l11 + 1864) & 0xFFFFFFFF);
continue 1;
B969:
$l50 = sqrt((($l64 * $l64) + ($l63 * $l63)));
$l46 = (int)(($l50 > (1.0E-9)));
$l53 = ($l46) ? (namespace\__fdiv($l63, $l50)) : (0.7071067811865475);
$l53 = (($l2 < 3)) ? $l53 : (-$l53);
$l50 = ($l46) ? (namespace\__fdiv($l64, $l50)) : (0.7071067811865475);
$t296 = $l6;
if ($t296 === 0) { goto B1069; } elseif ($t296 === 1) { goto B968; } elseif ($t296 === 2) { goto B968; } elseif ($t296 === 3) { goto B1069; } else { goto B968; }
B1069:
$l50 = -$l50;
B968:
namespace\__copy($__bloodpdfEngineM, ($l11 + 1096) & 0xFFFFFFFF, $l35, 72);
F1558::run(($l11 + 1096) & 0xFFFFFFFF);
F137::run(($l11 + 1864) & 0xFFFFFFFF);
namespace\__storeI328($l11 + 1161, 1);
$l52 = ($l63 * (0.5)) + $l52;
$l51 = (($l63 * (\abs($l50))) + ($l64 * (\abs($l53)))) * (0.5);
$l50 = $l50 * $l51;
namespace\__storeF64($l11 + 1152, $l52 + $l50);
$l54 = ($l64 * (0.5)) + $l67;
$l53 = $l53 * $l51;
namespace\__storeF64($l11 + 1144, $l54 + $l53);
namespace\__storeF64($l11 + 1136, $l52 - $l50);
namespace\__storeF64($l11 + 1128, $l54 - $l53);
F1553::run(($l11 + 1064) & 0xFFFFFFFF, $l5);
$t297 = namespace\__loadF64($l11 + 1080);
$t298 = namespace\__loadF64($l11 + 1088);
F1554::run(($l11 + 1000) & 0xFFFFFFFF, $l14, $t297, $t298);
F1559::run($l0, ($l11 + 1064) & 0xFFFFFFFF, ($l11 + 1000) & 0xFFFFFFFF, ($l11 + 1096) & 0xFFFFFFFF);
continue 1;
B967:
F975::run($l0, ($l11 + 1368) & 0xFFFFFFFF, $l3);
$l2 = 0;
$l56 = (namespace\__loadI328U($l11 + 1640));
$l47 = (namespace\__loadI328U($l11 + 1704));
$l6 = $l74 & 1;
$l72 = $l72 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l52 < $l54))) === 0))) { goto B1108; }
$l50 = $l67;
if ((($l2 <= 255))) { goto B1107; }
if (((($l56 & 255) !== 1))) { goto B1114; }
F545::run(($l11 + 1640) & 0xFFFFFFFF);
B1114:
if (((($l47 & 255) !== 1))) { goto B1119; }
F138::run(($l11 + 1704) & 0xFFFFFFFF);
B1119:
if (($l46 & 255)) { goto B1106; }
goto B616;
B1108:
if (((($l56 & 255) !== 1))) { goto B1128; }
F545::run(($l11 + 1640) & 0xFFFFFFFF);
B1128:
if (((($l47 & 255) !== 1))) { goto B1133; }
F138::run(($l11 + 1704) & 0xFFFFFFFF);
B1133:
if (($l46 & 255)) { goto B1106; }
goto B616;
B1107:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l50 < $l51))) === 0))) { goto B1142; }
if ((($l2 > 255))) { goto B1142; }
namespace\__storeF64($l11 + 992, $l63);
namespace\__storeF64($l11 + 984, $l64);
namespace\__storeF64($l11 + 976, $l52);
namespace\__storeF64($l11 + 968, $l50);
if (((($l46 & 255) === 0))) { goto B1154; }
namespace\__storeI64($l34, 0);
namespace\__storeI64($l34 + 8, 0);
namespace\__zero24($l11 + 352);
namespace\__storeI64($l11 + 344, 0);
namespace\__copy($__bloodpdfEngineM, ($l11 + 64) & 0xFFFFFFFF, $l35, 72);
F1558::run(($l11 + 64) & 0xFFFFFFFF);
namespace\__storeI64($l11 + 384, -4647714812233515008);
namespace\__storeI64($l11 + 376, -4647714812233515008);
F1559::run($l0, ($l11 + 968) & 0xFFFFFFFF, ($l11 + 344) & 0xFFFFFFFF, ($l11 + 64) & 0xFFFFFFFF);
goto B1153;
B1154:
if (((($l47 & 255) === 0))) { goto B1170; }
namespace\__storeI64($l32, 0);
namespace\__storeI64($l32 + 8, 0);
namespace\__zero24($l11 + 288);
namespace\__storeI64($l11 + 280, 0);
namespace\__copy($__bloodpdfEngineM, ($l11 + 64) & 0xFFFFFFFF, $l33, 152);
F1558::run($l29);
namespace\__storeI64($l11 + 320, -4647714812233515008);
namespace\__storeI64($l11 + 312, -4647714812233515008);
F1560::run($l0, ($l11 + 968) & 0xFFFFFFFF, ($l11 + 280) & 0xFFFFFFFF, ($l11 + 64) & 0xFFFFFFFF);
goto B1153;
B1170:
if (((($l56 & 255) === 0))) { goto B1153; }
namespace\__storeI64($l30, 0);
namespace\__storeI64($l30 + 8, 0);
namespace\__zero24($l11 + 224);
namespace\__storeI64($l11 + 216, 0);
namespace\__copy($__bloodpdfEngineM, ($l11 + 64) & 0xFFFFFFFF, $l31, 56);
F1558::run(($l11 + 64) & 0xFFFFFFFF);
namespace\__storeI64($l11 + 256, -4647714812233515008);
namespace\__storeI64($l11 + 248, -4647714812233515008);
F1923::run($l0, ($l11 + 968) & 0xFFFFFFFF, ($l11 + 216) & 0xFFFFFFFF, ($l11 + 64) & 0xFFFFFFFF);
B1153:
if ((($l6 === 0))) { goto B1200; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l50 = $l53 + $l50;
continue 1;
B1200:
break;
}
$l2 = ($l2 + 1) & 0xFFFFFFFF;
B1142:
if (($l72)) { goto B1105; }
if (((($l56 & 255) !== 1))) { goto B1213; }
F545::run(($l11 + 1640) & 0xFFFFFFFF);
B1213:
if (((($l47 & 255) !== 1))) { goto B1218; }
F138::run(($l11 + 1704) & 0xFFFFFFFF);
B1218:
if (((($l46 & 255) === 0))) { goto B616; }
B1106:
F137::run(($l11 + 1864) & 0xFFFFFFFF);
goto B616;
B1105:
$l52 = $l73 + $l52;
continue 1;
}
B616:
F1414::run($l0);
B615:
if (((($l65 & 255) === 0))) { continue 1; }
namespace\__storeI328((namespace\f255($l0, 624, 331764427)), 8);
$t321 = namespace\__loadI64($l0 + 8);
namespace\__storeI64($l0 + 8, (\is_int($v64 = $t321 + 1) ? $v64 : namespace\__add64($t321, 1)));
continue 1;
B241:
break;
}
namespace\f48(165882213, 103);
namespace\__trap();
}
}
