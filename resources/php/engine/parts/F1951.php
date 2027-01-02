<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1951 {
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
$l17 = ($l1 + 3133) & 0xFFFFFFFF;
$l18 = ($l1 + 3134) & 0xFFFFFFFF;
$l19 = ($l1 + 1232) & 0xFFFFFFFF;
$l20 = ($l1 + 1080) & 0xFFFFFFFF;
$l21 = ($l1 + 1016) & 0xFFFFFFFF;
$l22 = ($l1 + 176) & 0xFFFFFFFF;
$l23 = ($l1 + 600) & 0xFFFFFFFF;
$l24 = ($l1 + 2528) & 0xFFFFFFFF;
if (($addr = $l1 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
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
$l42 = ($l1 + 3058) & 0xFFFFFFFF;
$l43 = ($l1 + 1864) & 0xFFFFFFFF;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === $l26))) { goto B104; }
$l44 = (\is_int($v64 = $l25 - $l4) ? $v64 : namespace\__sub64($l25, $l4));
$l6 = (int)(($l25 === $l4));
if ((($l6 === 0))) { goto B108; }
namespace\__storeI32($l11 + 1948, 0);
if (($addr = $l1 + 2544) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l45 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l2 = (int)(($l45 === 0));
namespace\__storeI64($l11 + 1960, ($l2) ? 0 : -5764607523034234880);
if (($addr = $l1 + 2528) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l46 = (int)(($l45 < -6917529027641081856));
namespace\__storeI32($l11 + 1944, ($l46) ? $l24 : $t8);
if (($addr = $l1 + 2536) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
namespace\__storeI64($l11 + 1952, ($l46) ? (((($l45 >> 56) & 255)) & 31) : $t9);
if (($l2)) { goto B125; }
namespace\f115(($l11 + 1944) & 0xFFFFFFFF);
B125:
namespace\__copy($__bloodpdfEngineM, ($l11 + 888) & 0xFFFFFFFF, $l23, 80);
if (($addr = $l11 + 888) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 1))) { goto B131; }
F1952::run(($l11 + 888) & 0xFFFFFFFF);
B131:
namespace\__copy($__bloodpdfEngineM, ($l11 + 1864) & 0xFFFFFFFF, ($l11 + 888) & 0xFFFFFFFF, 80);
namespace\__copy($__bloodpdfEngineM, ($l11 + 728) & 0xFFFFFFFF, $l22, 160);
if (($addr = $l11 + 728) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 1))) { goto B140; }
F1953::run(($l11 + 728) & 0xFFFFFFFF);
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
$l2 = ((namespace\__loadI32($l1 + 2552)) + (namespace\__mul32((($l45 & 0xFFFFFFFF)), 440))) & 0xFFFFFFFF;
$l45 = (namespace\__loadI64($l2 + 424));
$l46 = (int)(($l45 === 0));
namespace\__storeI64($l11 + 1960, ($l46) ? 0 : -5764607523034234880);
$t20 = namespace\__loadI32($l2 + 408);
$l47 = (int)(($l45 < -6917529027641081856));
namespace\__storeI32($l11 + 1944, ($l47) ? (($l2 + 408) & 0xFFFFFFFF) : $t20);
$t21 = namespace\__loadI64($l2 + 416);
namespace\__storeI64($l11 + 1952, ($l47) ? (((($l45 >> 56) & 255)) & 31) : $t21);
if (($l46)) { goto B176; }
namespace\f115(($l11 + 1944) & 0xFFFFFFFF);
B176:
namespace\__copy($__bloodpdfEngineM, ($l11 + 888) & 0xFFFFFFFF, ($l2 + 160) & 0xFFFFFFFF, 80);
if ((((namespace\__loadI328U($l11 + 888)) !== 1))) { goto B182; }
F1952::run(($l11 + 888) & 0xFFFFFFFF);
B182:
namespace\__copy($__bloodpdfEngineM, ($l11 + 1864) & 0xFFFFFFFF, ($l11 + 888) & 0xFFFFFFFF, 80);
namespace\__copy($__bloodpdfEngineM, ($l11 + 728) & 0xFFFFFFFF, $l2, 160);
if ((((namespace\__loadI328U($l11 + 728)) !== 1))) { goto B190; }
F1953::run(($l11 + 728) & 0xFFFFFFFF);
B190:
namespace\__copy($__bloodpdfEngineM, ($l11 + 1704) & 0xFFFFFFFF, ($l11 + 728) & 0xFFFFFFFF, 160);
namespace\__copy($__bloodpdfEngineM, ($l11 + 664) & 0xFFFFFFFF, ($l2 + 240) & 0xFFFFFFFF, 64);
if ((((namespace\__loadI328U($l11 + 664)) !== 1))) { goto B101; }
B102:
F1954::run(($l11 + 664) & 0xFFFFFFFF);
B101:
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
namespace\__copy($__bloodpdfEngineM, ($l11 + 1640) & 0xFFFFFFFF, ($l11 + 664) & 0xFFFFFFFF, 64);
if (($addr = $l11 + 1960) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l45 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l11 + 1952) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = (($l45 < -6917529027641081856)) ? (((($l45 >> 56) & 255)) & 31) : $t30;
if ((($l48 !== 0))) { goto B206; }
if (($addr = $l11 + 1864) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])) & 255)) { goto B206; }
if (($addr = $l11 + 1704) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])) & 255)) { goto B206; }
if (($addr = $l11 + 664) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])) & 255)) { goto B206; }
if (($addr = $l11 + 1640) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 1))) { goto B227; }
F555::run(($l11 + 664) & 0xFFFFFFFF);
B227:
if ((($l45 < 1))) { continue 1; }
namespace\f64(($l11 + 1944) & 0xFFFFFFFF);
continue 1;
B206:
if (($l6)) { goto B241; }
$l49 = (\is_int($v64 = $l44 + -1) ? $v64 : namespace\__add64($l44, -1));
if ((!(($l49 ^ \PHP_INT_MIN) < ($l25 ^ \PHP_INT_MIN)))) { goto B239; }
$l2 = ((namespace\__loadI32($l1 + 2552)) + (namespace\__mul32((($l49 & 0xFFFFFFFF)), 440))) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l11 + 1584) & 0xFFFFFFFF, ($l2 + 304) & 0xFFFFFFFF, 56);
namespace\__copy($__bloodpdfEngineM, ($l11 + 1536) & 0xFFFFFFFF, ($l2 + 360) & 0xFFFFFFFF, 48);
namespace\__storeI328($l11 + 1534, (namespace\__loadI328U((($l2 + 434) & 0xFFFFFFFF))));
namespace\__storeI3216($l11 + 1532, (namespace\__loadI3216U($l2 + 432)));
$l6 = ($l2 + 436) & 0xFFFFFFFF;
$l2 = ($l2 + 435) & 0xFFFFFFFF;
goto B240;
B241:
namespace\__copy($__bloodpdfEngineM, ($l11 + 1584) & 0xFFFFFFFF, $l20, 56);
namespace\__copy($__bloodpdfEngineM, ($l11 + 1536) & 0xFFFFFFFF, $l19, 48);
namespace\__storeI328($l11 + 1534, (namespace\__loadI328U($l42)));
namespace\__storeI3216($l11 + 1532, (namespace\__loadI3216U($l1 + 3056)));
$l2 = $l18;
$l6 = $l17;
B240:
$l6 = (namespace\__loadI328U($l6));
$l46 = (namespace\__loadI328U($l2));
$l50 = $l38;
$l51 = $l39;
$l52 = $l40;
$l53 = $l41;
$l47 = $l13 & 1;
if (($l47)) { goto B276; }
$l54 = (namespace\__loadF64($l27 + 600));
$l55 = (namespace\__loadF64($l27 + 584));
$l2 = (int)(($l55 > (0.5)));
if (($l2)) { goto B282; }
$l50 = $l38;
$l51 = $l39;
$l52 = $l40;
$l53 = $l41;
if (((((int)(($l54 > (0.5)))) === 0))) { goto B276; }
B282:
$l53 = $l41;
$l56 = (int)(($l54 > (0.5)));
if ((($l56 === 0))) { goto B296; }
$t56 = namespace\__loadF64($l27 + 592);
$l53 = $l41 - $t56;
B296:
$l50 = $l38;
$l52 = $l40;
if ((($l2 === 0))) { goto B305; }
$t58 = namespace\__loadF64($l27 + 576);
$l52 = $l40 - $t58;
$l50 = $l55;
B305:
$l51 = ($l56) ? $l54 : $l39;
B276:
namespace\__storeF64($l11 + 1520, $l50);
namespace\__storeF64($l11 + 1512, $l51);
namespace\__storeF64($l11 + 1504, $l52);
namespace\__storeF64($l11 + 1496, $l53);
$l2 = $l10 & 1;
if (($l2)) { goto B323; }
$t60 = $l46;
if ($t60 === 0) { goto B328; } elseif ($t60 === 1) { goto B330; } elseif ($t60 === 2) { goto B329; } else { goto B328; }
B330:
F1628::run(($l11 + 632) & 0xFFFFFFFF, ($l11 + 1496) & 0xFFFFFFFF, $l16);
goto B327;
B329:
F1628::run(($l11 + 600) & 0xFFFFFFFF, ($l11 + 1496) & 0xFFFFFFFF, $l16);
F1628::run(($l11 + 632) & 0xFFFFFFFF, ($l11 + 600) & 0xFFFFFFFF, $l15);
goto B327;
B328:
namespace\__storeI64($l11 + 656, (namespace\__loadI64($l11 + 1520)));
namespace\__storeI64($l11 + 648, (namespace\__loadI64($l11 + 1512)));
namespace\__storeI64($l11 + 640, (namespace\__loadI64($l11 + 1504)));
namespace\__storeI64($l11 + 632, (namespace\__loadI64($l11 + 1496)));
B327:
namespace\__storeI64($l11 + 1488, (namespace\__loadI64($l11 + 656)));
namespace\__storeI64($l11 + 1480, (namespace\__loadI64($l11 + 648)));
namespace\__storeI64($l11 + 1472, (namespace\__loadI64($l11 + 640)));
namespace\__storeI64($l11 + 1464, (namespace\__loadI64($l11 + 632)));
$t69 = $l6;
if ($t69 === 0) { goto B321; } elseif ($t69 === 1) { goto B320; } elseif ($t69 === 2) { goto B319; } elseif ($t69 === 3) { goto B322; } else { goto B321; }
B323:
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
B322:
namespace\__storeI64($l11 + 1392, (namespace\__loadI64($l8 + 24)));
namespace\__storeI64($l11 + 1384, (namespace\__loadI64($l8 + 16)));
namespace\__storeI64($l11 + 1376, (namespace\__loadI64($l8 + 8)));
namespace\__storeI64($l11 + 1368, (namespace\__loadI64($l8)));
namespace\__copy($__bloodpdfEngineM, $l3, $l9, 64);
goto B318;
B321:
namespace\__storeI64($l11 + 1392, (namespace\__loadI64($l8 + 24)));
namespace\__storeI64($l11 + 1384, (namespace\__loadI64($l8 + 16)));
namespace\__storeI64($l11 + 1376, (namespace\__loadI64($l8 + 8)));
namespace\__storeI64($l11 + 1368, (namespace\__loadI64($l8)));
namespace\__copy($__bloodpdfEngineM, $l3, $l9, 64);
goto B318;
B320:
F1628::run(($l11 + 568) & 0xFFFFFFFF, $l5, $l16);
F1625::run(($l11 + 1368) & 0xFFFFFFFF, ($l11 + 568) & 0xFFFFFFFF);
F1405::run($l3, $l7, $l16);
goto B318;
B319:
F1628::run(($l11 + 536) & 0xFFFFFFFF, $l5, $l16);
F1628::run(($l11 + 504) & 0xFFFFFFFF, ($l11 + 536) & 0xFFFFFFFF, $l15);
F1625::run(($l11 + 1368) & 0xFFFFFFFF, ($l11 + 504) & 0xFFFFFFFF);
F1405::run(($l11 + 440) & 0xFFFFFFFF, $l7, $l16);
F1405::run($l3, ($l11 + 440) & 0xFFFFFFFF, $l15);
B318:
$l52 = (namespace\__loadF64($l11 + 1392));
$l51 = (namespace\__loadF64($l11 + 1376));
$l53 = (namespace\__loadF64($l11 + 1368));
$l50 = (namespace\__loadF64($l11 + 1384));
namespace\__copy($__bloodpdfEngineM, ($l11 + 1304) & 0xFFFFFFFF, $l3, 64);
if ((($l50 <= (0.0)))) { goto B423; }
if ((($l52 <= (0.0)))) { goto B423; }
if (($l12)) { goto B422; }
$l54 = $l53;
$l55 = $l51;
$l60 = $l50;
$l61 = $l52;
if (($l2)) { goto B420; }
$l54 = $l53;
$l55 = $l51;
$l60 = $l50;
$l61 = $l52;
if (($l6)) { goto B420; }
$l54 = $l53;
$l55 = $l51;
$l60 = $l50;
$l61 = $l52;
$t91 = namespace\__loadF64($l27 + 624);
$t92 = namespace\__loadF64($l27 + 616);
if (((((int)(($t91 > $t92))) === 0))) { goto B421; }
goto B420;
B423:
if ((((namespace\__loadI328U($l11 + 1640)) !== 1))) { goto B452; }
F555::run(($l11 + 664) & 0xFFFFFFFF);
B452:
if ((((namespace\__loadI328U($l11 + 1704)) !== 1))) { goto B458; }
F132::run(($l11 + 1704) & 0xFFFFFFFF);
B458:
if ((((namespace\__loadI328U($l11 + 1864)) !== 1))) { goto B464; }
F131::run(($l11 + 1864) & 0xFFFFFFFF);
B464:
if ((($l45 < 1))) { continue 1; }
namespace\f64(($l11 + 1944) & 0xFFFFFFFF);
continue 1;
B422:
$l54 = $l53;
$l55 = $l51;
$l60 = $l50;
$l61 = $l52;
if (($l2)) { goto B420; }
$l54 = $l53;
$l55 = $l51;
$l60 = $l50;
$l61 = $l52;
if (($l6)) { goto B420; }
B421:
$l54 = $l53;
$l55 = $l51;
$l60 = $l50;
$l61 = $l52;
if (((namespace\__loadI328U($l1 + 3103)))) { goto B420; }
F1628::run(($l11 + 408) & 0xFFFFFFFF, $l5, $l16);
F1625::run(($l11 + 64) & 0xFFFFFFFF, ($l11 + 408) & 0xFFFFFFFF);
$l61 = (namespace\__loadF64($l11 + 64));
$l54 = $l53;
if ((((namespace\__loadI328U($l1 + 2780)) !== 2))) { goto B500; }
$l54 = $l53;
if ((((namespace\__loadI328U($l1 + 2779)) !== 255))) { goto B500; }
$l54 = $l53;
if ((($l53 > $l61))) { goto B500; }
$l54 = $l53;
if ((($l61 != $l61))) { goto B500; }
$l54 = $l61;
if ((($l53 != $l61))) { goto B500; }
$l54 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l61))[1]) & (\unpack('q', \pack('e', $l53))[1]))))[1];
B500:
$l62 = (namespace\__loadF64($l11 + 88));
$l63 = (namespace\__loadF64($l11 + 80));
$l64 = (namespace\__loadF64($l11 + 72));
$l55 = $l51;
if ((((namespace\__loadI328U($l1 + 2732)) !== 2))) { goto B526; }
$l55 = $l51;
if ((((namespace\__loadI328U($l1 + 2731)) !== 255))) { goto B526; }
$l55 = $l51;
if ((($l51 > $l64))) { goto B526; }
$l55 = $l51;
if ((($l64 != $l64))) { goto B526; }
$l55 = $l64;
if ((($l51 != $l64))) { goto B526; }
$l55 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l64))[1]) & (\unpack('q', \pack('e', $l51))[1]))))[1];
B526:
$l60 = $l53 + $l50;
if ((((namespace\__loadI328U($l1 + 2748)) !== 2))) { goto B546; }
if ((((namespace\__loadI328U($l1 + 2747)) !== 255))) { goto B546; }
$l61 = $l61 + $l63;
if ((($l60 < $l61))) { goto B546; }
if ((($l61 != $l61))) { goto B546; }
if ((($l60 == $l61))) { goto B558; }
$l60 = $l61;
goto B546;
B558:
$l60 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l61))[1]) | (\unpack('q', \pack('e', $l60))[1]))))[1];
B546:
$l61 = $l51 + $l52;
if ((((namespace\__loadI328U($l1 + 2764)) !== 2))) { goto B567; }
if ((((namespace\__loadI328U($l1 + 2763)) !== 255))) { goto B567; }
$l64 = $l64 + $l62;
if ((($l61 < $l64))) { goto B567; }
if ((($l64 != $l64))) { goto B567; }
if ((($l61 == $l64))) { goto B579; }
$l61 = $l64;
goto B567;
B579:
$l61 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l64))[1]) | (\unpack('q', \pack('e', $l61))[1]))))[1];
B567:
$l61 = $l61 - $l55;
$l60 = $l60 - $l54;
B420:
F1621::run(($l11 + 1302) & 0xFFFFFFFF, ($l11 + 1532) & 0xFFFFFFFF);
$l46 = (namespace\__loadI328U($l11 + 1303));
$l56 = (namespace\__loadI328U($l11 + 1302));
$l49 = (namespace\__loadI64($l43));
if (((((int)(($l49 === 0))) === 0))) { goto B596; }
$l65 = 0;
goto B595;
B596:
$l65 = (namespace\__loadI328U((((namespace\__loadI32($l1 + 1856)) + (((namespace\__remu64($l44, $l49)) & 0xFFFFFFFF))) & 0xFFFFFFFF)));
B595:
if ((($l45 < 1))) { goto B608; }
namespace\f64(($l11 + 1944) & 0xFFFFFFFF);
B608:
if ((($l48 === 0))) { goto B615; }
if ((((namespace\__loadI328U($l11 + 1640)) !== 1))) { goto B618; }
F555::run(($l11 + 664) & 0xFFFFFFFF);
B618:
if ((((namespace\__loadI328U($l11 + 1704)) !== 1))) { goto B624; }
F132::run(($l11 + 1704) & 0xFFFFFFFF);
B624:
if ((((namespace\__loadI328U($l11 + 1864)) !== 1))) { goto B630; }
F131::run(($l11 + 1864) & 0xFFFFFFFF);
B630:
if (($l12)) { continue 1; }
$t152 = namespace\__loadI64($l27 + 224);
if ((!(($l44 ^ \PHP_INT_MIN) < ($t152 ^ \PHP_INT_MIN)))) { continue 1; }
$t154 = namespace\__loadI64($l27 + 200);
$l2 = (namespace\__loadI32((((namespace\__loadI32($l27 + 216)) + (((($l44 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((!(($l2 ^ \PHP_INT_MIN) < ($t154 ^ \PHP_INT_MIN)))) { continue 1; }
$l6 = ((namespace\__loadI32($l27 + 192)) + ((($l2 * 48) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l50 = (namespace\__loadF64($l6 + 24));
if ((($l50 <= (0.0)))) { continue 1; }
$l52 = (namespace\__loadF64($l6 + 32));
if ((($l52 <= (0.0)))) { continue 1; }
$l51 = (namespace\__loadF64($l11 + 1480));
$l63 = (namespace\__loadF64($l11 + 1488));
F1620::run(($l11 + 48) & 0xFFFFFFFF, ($l11 + 1532) & 0xFFFFFFFF, ($l11 + 1584) & 0xFFFFFFFF, $l51, $l63, $l50, $l52);
$l52 = (namespace\__loadF64($l11 + 56));
$l53 = (namespace\__loadF64($l11 + 48));
if (((((int)(($l53 >= (0.01)))) === 0))) { continue 1; }
if (((((int)(($l52 >= (0.01)))) === 0))) { continue 1; }
$t169 = namespace\__loadF64($l11 + 1464);
F1622::run(($l11 + 1272) & 0xFFFFFFFF, $l56, $t169, $l51, $l54, $l53, ($l11 + 1536) & 0xFFFFFFFF);
$l47 = (namespace\__loadI328U($l11 + 1288));
$l64 = (namespace\__loadF64($l11 + 1280));
$l62 = (namespace\__loadF64($l11 + 1272));
$t173 = namespace\__loadF64($l11 + 1472);
F1622::run(($l11 + 1248) & 0xFFFFFFFF, $l46, $t173, $l63, $l55, $l52, $l37);
if (((($l53 + $l62) <= ($l54 + (0.01))))) { continue 1; }
$l51 = (namespace\__loadF64($l11 + 1248));
if (((($l52 + $l51) <= ($l55 + (0.01))))) { continue 1; }
$l54 = ($l54 + $l60) + (-0.01);
if ((($l62 >= $l54))) { continue 1; }
$l55 = ($l55 + $l61) + (-0.01);
if ((($l51 >= $l55))) { continue 1; }
$l56 = (namespace\__loadI328U($l11 + 1264));
$l60 = (namespace\__loadF64($l11 + 1256));
if (((($l65 & 255) === 0))) { goto B696; }
$l2 = (namespace\f249($l0, 624, 331764427));
namespace\__storeI328($l2 + 16, $l65);
namespace\__storeI64($l2 + 8, 4607182418800017408);
namespace\__storeI328($l2, 7);
$t183 = namespace\__loadI64($l0 + 8);
namespace\__storeI64($l0 + 8, (\is_int($v64 = $t183 + 1) ? $v64 : namespace\__add64($t183, 1)));
B696:
F1012::run($l0, ($l11 + 1368) & 0xFFFFFFFF, $l3);
$l2 = 0;
$l46 = $l47 & 1;
$l47 = $l56 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l51 < $l55))) === 0))) { goto B614; }
if ((($l2 > 255))) { goto B614; }
$l50 = $l62;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l50 < $l54))) === 0))) { goto B718; }
if ((($l2 > 255))) { goto B718; }
F1623::run($l0, $l6, ($l11 + 1464) & 0xFFFFFFFF, $l50, $l51, $l53, $l52);
if ((($l46 === 0))) { goto B726; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l50 = $l64 + $l50;
continue 1;
B726:
break;
}
$l2 = ($l2 + 1) & 0xFFFFFFFF;
B718:
if ((($l47 === 0))) { goto B614; }
$l51 = $l60 + $l51;
continue 1;
}
B615:
if (($l2)) { goto B744; }
F1625::run(($l11 + 1216) & 0xFFFFFFFF, ($l11 + 1464) & 0xFFFFFFFF);
goto B743;
B744:
namespace\__storeI64($l11 + 1240, (namespace\__loadI64($l11 + 1488)));
namespace\__storeI64($l11 + 1232, (namespace\__loadI64($l11 + 1480)));
namespace\__storeI64($l11 + 1224, (namespace\__loadI64($l11 + 1472)));
namespace\__storeI64($l11 + 1216, (namespace\__loadI64($l11 + 1464)));
B743:
$l62 = (namespace\__loadF64($l11 + 1232));
$l2 = (namespace\__loadI328U($l11 + 1632));
if ((($l2 !== 3))) { goto B763; }
namespace\f562(($l11 + 32) & 0xFFFFFFFF, ($l11 + 1584) & 0xFFFFFFFF, $l62);
$l66 = (namespace\__loadF64($l11 + 1240));
namespace\f562(($l11 + 16) & 0xFFFFFFFF, $l36, $l66);
$t199 = namespace\__loadF64($l11 + 40);
$l64 = (((namespace\__loadI64($l11 + 32)) === 0)) ? $l62 : $t199;
if ((((namespace\__loadI64($l11 + 16)) === 0))) { goto B762; }
$t203 = namespace\__loadI64($l11 + 24);
$l63 = \unpack('e', \pack('q', $t203))[1];
goto B761;
B763:
$l66 = (namespace\__loadF64($l11 + 1240));
$l64 = $l62;
B762:
$l63 = $l66;
B761:
if ((($l64 <= (0.0)))) { goto B791; }
if ((($l63 <= (0.0)))) { goto B791; }
F1620::run($l11, ($l11 + 1532) & 0xFFFFFFFF, ($l11 + 1584) & 0xFFFFFFFF, $l62, $l66, $l64, $l63);
$l64 = (namespace\__loadF64($l11));
if (((((int)(($l64 >= (0.01)))) === 0))) { goto B790; }
$l63 = (namespace\__loadF64($l11 + 8));
if (((((int)(($l63 >= (0.01)))) === 0))) { goto B790; }
$l67 = (F1943::run(($l11 + 1536) & 0xFFFFFFFF, $l62 - $l64));
$t212 = F1943::run($l37, $l66 - $l63);
$l68 = (namespace\__loadF64($l11 + 1224));
$l69 = $t212 + $l68;
$l70 = (namespace\__loadF64($l11 + 1216));
$l71 = $l67 + $l70;
if (((((int)(((\abs(($l71 - $l53))) < (0.01)))) === 0))) { goto B788; }
if (((((int)(((\abs(($l69 - $l51))) < (0.01)))) === 0))) { goto B788; }
if (((((int)(((\abs(($l64 - $l50))) < (0.01)))) === 0))) { goto B788; }
if (((((int)(((\abs(($l63 - $l52))) < (0.01)))) === 0))) { goto B788; }
if (((($l65 & 255) === 0))) { goto B822; }
$l2 = (namespace\f249($l0, 624, 331764427));
namespace\__storeI328($l2 + 16, $l65);
namespace\__storeI64($l2 + 8, 4607182418800017408);
namespace\__storeI328($l2, 7);
$t221 = namespace\__loadI64($l0 + 8);
namespace\__storeI64($l0 + 8, (\is_int($v64 = $t221 + 1) ? $v64 : namespace\__add64($t221, 1)));
B822:
if ((((namespace\__loadI328U($l11 + 1864)) === 0))) { goto B789; }
if ((((namespace\__loadI328U($l11 + 1640)) !== 1))) { goto B836; }
F555::run(($l11 + 664) & 0xFFFFFFFF);
B836:
if ((((namespace\__loadI328U($l11 + 1704)) !== 1))) { goto B842; }
F132::run(($l11 + 1704) & 0xFFFFFFFF);
B842:
namespace\__copy($__bloodpdfEngineM, ($l11 + 64) & 0xFFFFFFFF, $l35, 72);
F1630::run(($l11 + 64) & 0xFFFFFFFF);
F131::run(($l11 + 1864) & 0xFFFFFFFF);
F1631::run($l0, ($l11 + 1368) & 0xFFFFFFFF, $l3, ($l11 + 64) & 0xFFFFFFFF);
goto B613;
B791:
if ((((namespace\__loadI328U($l11 + 1640)) !== 1))) { goto B854; }
F555::run(($l11 + 664) & 0xFFFFFFFF);
B854:
if ((((namespace\__loadI328U($l11 + 1704)) !== 1))) { goto B860; }
F132::run(($l11 + 1704) & 0xFFFFFFFF);
B860:
if ((((namespace\__loadI328U($l11 + 1864)) !== 1))) { continue 1; }
F131::run(($l11 + 1864) & 0xFFFFFFFF);
continue 1;
B790:
if ((((namespace\__loadI328U($l11 + 1640)) !== 1))) { goto B872; }
F555::run(($l11 + 664) & 0xFFFFFFFF);
B872:
if ((((namespace\__loadI328U($l11 + 1704)) !== 1))) { goto B878; }
F132::run(($l11 + 1704) & 0xFFFFFFFF);
B878:
if ((((namespace\__loadI328U($l11 + 1864)) !== 1))) { continue 1; }
F131::run(($l11 + 1864) & 0xFFFFFFFF);
continue 1;
B789:
$l2 = (namespace\__loadI328U($l11 + 1640));
if ((((namespace\__loadI328U($l11 + 1704)) === 0))) { goto B892; }
if (((($l2 & 255) !== 1))) { goto B896; }
F555::run(($l11 + 664) & 0xFFFFFFFF);
B896:
namespace\__copy($__bloodpdfEngineM, ($l11 + 64) & 0xFFFFFFFF, $l33, 152);
F1630::run($l29);
F132::run(($l11 + 1704) & 0xFFFFFFFF);
F1632::run($l0, ($l11 + 1368) & 0xFFFFFFFF, $l3, ($l11 + 64) & 0xFFFFFFFF);
goto B613;
B892:
if (((($l2 & 255) === 0))) { goto B613; }
namespace\__copy($__bloodpdfEngineM, ($l11 + 64) & 0xFFFFFFFF, $l28, 56);
F1630::run(($l11 + 64) & 0xFFFFFFFF);
F555::run(($l11 + 664) & 0xFFFFFFFF);
F1944::run($l0, ($l11 + 1368) & 0xFFFFFFFF, $l3, ($l11 + 64) & 0xFFFFFFFF);
goto B613;
B788:
if (($l47)) { goto B916; }
if ((((namespace\__loadF64($l27 + 584)) > (0.5)))) { goto B920; }
if (((((int)(((namespace\__loadF64($l27 + 600)) > (0.5)))) === 0))) { goto B916; }
if ((($l2 !== 3))) { goto B919; }
goto B916;
B920:
if ((($l2 === 3))) { goto B916; }
B919:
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
goto B915;
B916:
F1622::run(($l11 + 1192) & 0xFFFFFFFF, $l56, $l70, $l62, $l54, $l64, ($l11 + 1536) & 0xFFFFFFFF);
$l74 = (namespace\__loadI328U($l11 + 1208));
$l53 = (namespace\__loadF64($l11 + 1200));
$l67 = (namespace\__loadF64($l11 + 1192));
F1622::run(($l11 + 1168) & 0xFFFFFFFF, $l46, $l68, $l66, $l55, $l63, $l37);
$l47 = 0;
$l72 = (namespace\__loadI328U($l11 + 1184));
$l73 = (namespace\__loadF64($l11 + 1176));
$l52 = (namespace\__loadF64($l11 + 1168));
B915:
if (((($l64 + $l67) <= ($l54 + (0.01))))) { goto B968; }
if (((($l63 + $l52) <= ($l55 + (0.01))))) { goto B968; }
$l51 = ($l54 + $l60) + (-0.01);
if ((($l67 >= $l51))) { goto B968; }
$l54 = ($l55 + $l61) + (-0.01);
if ((($l52 >= $l54))) { goto B968; }
if (((($l65 & 255) === 0))) { goto B979; }
$l46 = (namespace\f249($l0, 624, 331764427));
namespace\__storeI328($l46 + 16, $l65);
namespace\__storeI64($l46 + 8, 4607182418800017408);
namespace\__storeI328($l46, 7);
$t264 = namespace\__loadI64($l0 + 8);
namespace\__storeI64($l0 + 8, (\is_int($v64 = $t264 + 1) ? $v64 : namespace\__add64($t264, 1)));
B979:
$l46 = (namespace\__loadI328U($l11 + 1864));
if (($l6)) { goto B965; }
if (((($l46 & 255) === 0))) { goto B965; }
if (((F1495::run(($l11 + 1304) & 0xFFFFFFFF)) & 1)) { goto B965; }
if ((($l2 === 3))) { goto B965; }
if (($l47)) { goto B1001; }
if (((((int)(((\abs(($l71 - $l70))) < (0.01)))) === 0))) { goto B965; }
if (((((int)(((\abs(($l69 - $l68))) < (0.01)))) === 0))) { goto B965; }
if (((((int)(((\abs(($l64 - $l62))) < (0.01)))) === 0))) { goto B965; }
if (((((int)(((\abs(($l63 - $l66))) < (0.01)))) === 0))) { goto B965; }
B1001:
if (((namespace\__loadI328U($l11 + 1936)))) { goto B965; }
if (((namespace\__loadI328U($l11 + 1937)) & 1)) { goto B965; }
if ((((namespace\__loadI328U($l11 + 1640)) !== 1))) { goto B1019; }
F555::run(($l11 + 664) & 0xFFFFFFFF);
B1019:
if ((((namespace\__loadI328U($l11 + 1704)) !== 1))) { goto B1025; }
F132::run(($l11 + 1704) & 0xFFFFFFFF);
B1025:
$l2 = (namespace\__loadI328U($l11 + 1938));
$l6 = ($l2 + 4294967295) & 0xFFFFFFFF;
if (((($l6 & 255) < 4))) { goto B967; }
$l50 = (namespace\__loadF64($l11 + 1896)) * (0.017453292519943295);
$l53 = (F212::run($l50));
$t288 = F211::run($l50);
$l50 = -$t288;
goto B966;
B968:
if ((((namespace\__loadI328U($l11 + 1640)) !== 1))) { goto B1044; }
F555::run(($l11 + 664) & 0xFFFFFFFF);
B1044:
if ((((namespace\__loadI328U($l11 + 1704)) !== 1))) { goto B1050; }
F132::run(($l11 + 1704) & 0xFFFFFFFF);
B1050:
if ((((namespace\__loadI328U($l11 + 1864)) !== 1))) { continue 1; }
F131::run(($l11 + 1864) & 0xFFFFFFFF);
continue 1;
B967:
$l50 = sqrt((($l64 * $l64) + ($l63 * $l63)));
$l46 = (int)(($l50 > (1.0E-9)));
$l53 = ($l46) ? (namespace\__fdiv($l63, $l50)) : (0.7071067811865475);
$l53 = (($l2 < 3)) ? $l53 : (-$l53);
$l50 = ($l46) ? (namespace\__fdiv($l64, $l50)) : (0.7071067811865475);
$t295 = $l6;
if ($t295 === 0) { goto B1067; } elseif ($t295 === 1) { goto B966; } elseif ($t295 === 2) { goto B966; } elseif ($t295 === 3) { goto B1067; } else { goto B966; }
B1067:
$l50 = -$l50;
B966:
namespace\__copy($__bloodpdfEngineM, ($l11 + 1096) & 0xFFFFFFFF, $l35, 72);
F1630::run(($l11 + 1096) & 0xFFFFFFFF);
F131::run(($l11 + 1864) & 0xFFFFFFFF);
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
F1625::run(($l11 + 1064) & 0xFFFFFFFF, $l5);
$t296 = namespace\__loadF64($l11 + 1080);
$t297 = namespace\__loadF64($l11 + 1088);
F1626::run(($l11 + 1000) & 0xFFFFFFFF, $l14, $t296, $t297);
F1631::run($l0, ($l11 + 1064) & 0xFFFFFFFF, ($l11 + 1000) & 0xFFFFFFFF, ($l11 + 1096) & 0xFFFFFFFF);
continue 1;
B965:
F1012::run($l0, ($l11 + 1368) & 0xFFFFFFFF, $l3);
$l2 = 0;
$l56 = (namespace\__loadI328U($l11 + 1640));
$l47 = (namespace\__loadI328U($l11 + 1704));
$l6 = $l74 & 1;
$l72 = $l72 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l52 < $l54))) === 0))) { goto B1106; }
$l50 = $l67;
if ((($l2 <= 255))) { goto B1105; }
if (((($l56 & 255) !== 1))) { goto B1112; }
F555::run(($l11 + 1640) & 0xFFFFFFFF);
B1112:
if (((($l47 & 255) !== 1))) { goto B1117; }
F132::run(($l11 + 1704) & 0xFFFFFFFF);
B1117:
if (($l46 & 255)) { goto B1104; }
goto B614;
B1106:
if (((($l56 & 255) !== 1))) { goto B1126; }
F555::run(($l11 + 1640) & 0xFFFFFFFF);
B1126:
if (((($l47 & 255) !== 1))) { goto B1131; }
F132::run(($l11 + 1704) & 0xFFFFFFFF);
B1131:
if (($l46 & 255)) { goto B1104; }
goto B614;
B1105:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l50 < $l51))) === 0))) { goto B1140; }
if ((($l2 > 255))) { goto B1140; }
namespace\__storeF64($l11 + 992, $l63);
namespace\__storeF64($l11 + 984, $l64);
namespace\__storeF64($l11 + 976, $l52);
namespace\__storeF64($l11 + 968, $l50);
if (((($l46 & 255) === 0))) { goto B1152; }
namespace\__storeI64($l34, 0);
namespace\__storeI64($l34 + 8, 0);
namespace\__zero24($l11 + 352);
namespace\__storeI64($l11 + 344, 0);
namespace\__copy($__bloodpdfEngineM, ($l11 + 64) & 0xFFFFFFFF, $l35, 72);
F1630::run(($l11 + 64) & 0xFFFFFFFF);
namespace\__storeI64($l11 + 384, -4647714812233515008);
namespace\__storeI64($l11 + 376, -4647714812233515008);
F1631::run($l0, ($l11 + 968) & 0xFFFFFFFF, ($l11 + 344) & 0xFFFFFFFF, ($l11 + 64) & 0xFFFFFFFF);
goto B1151;
B1152:
if (((($l47 & 255) === 0))) { goto B1168; }
namespace\__storeI64($l32, 0);
namespace\__storeI64($l32 + 8, 0);
namespace\__zero24($l11 + 288);
namespace\__storeI64($l11 + 280, 0);
namespace\__copy($__bloodpdfEngineM, ($l11 + 64) & 0xFFFFFFFF, $l33, 152);
F1630::run($l29);
namespace\__storeI64($l11 + 320, -4647714812233515008);
namespace\__storeI64($l11 + 312, -4647714812233515008);
F1632::run($l0, ($l11 + 968) & 0xFFFFFFFF, ($l11 + 280) & 0xFFFFFFFF, ($l11 + 64) & 0xFFFFFFFF);
goto B1151;
B1168:
if (((($l56 & 255) === 0))) { goto B1151; }
namespace\__storeI64($l30, 0);
namespace\__storeI64($l30 + 8, 0);
namespace\__zero24($l11 + 224);
namespace\__storeI64($l11 + 216, 0);
namespace\__copy($__bloodpdfEngineM, ($l11 + 64) & 0xFFFFFFFF, $l31, 56);
F1630::run(($l11 + 64) & 0xFFFFFFFF);
namespace\__storeI64($l11 + 256, -4647714812233515008);
namespace\__storeI64($l11 + 248, -4647714812233515008);
F1944::run($l0, ($l11 + 968) & 0xFFFFFFFF, ($l11 + 216) & 0xFFFFFFFF, ($l11 + 64) & 0xFFFFFFFF);
B1151:
if ((($l6 === 0))) { goto B1198; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l50 = $l53 + $l50;
continue 1;
B1198:
break;
}
$l2 = ($l2 + 1) & 0xFFFFFFFF;
B1140:
if (($l72)) { goto B1103; }
if (((($l56 & 255) !== 1))) { goto B1211; }
F555::run(($l11 + 1640) & 0xFFFFFFFF);
B1211:
if (((($l47 & 255) !== 1))) { goto B1216; }
F132::run(($l11 + 1704) & 0xFFFFFFFF);
B1216:
if (((($l46 & 255) === 0))) { goto B614; }
B1104:
F131::run(($l11 + 1864) & 0xFFFFFFFF);
goto B614;
B1103:
$l52 = $l73 + $l52;
continue 1;
}
B614:
F1482::run($l0);
B613:
if (((($l65 & 255) === 0))) { continue 1; }
namespace\__storeI328((namespace\f249($l0, 624, 331764427)), 8);
$t320 = namespace\__loadI64($l0 + 8);
namespace\__storeI64($l0 + 8, (\is_int($v64 = $t320 + 1) ? $v64 : namespace\__add64($t320, 1)));
continue 1;
B239:
break;
}
namespace\f48(165882213, 103);
namespace\__trap();
}
}
