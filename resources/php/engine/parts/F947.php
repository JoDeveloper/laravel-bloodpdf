<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F947 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0;
$l51 = 0;
$l52 = 0;
$l53 = 0;
$l54 = 0;
$l55 = 0;
$l56 = 0;
$l57 = 0;
$l58 = 0;
$l59 = 0;
$l60 = 0;
$l61 = 0;
$l62 = 0;
$l63 = 0;
$l64 = 0;
$l65 = 0;
$l66 = 0;
$l67 = 0;
$l68 = 0;
$l69 = 0;
$l70 = 0.0;
$l71 = 0;
$l72 = 0.0;
$l73 = 0.0;
$l74 = 0;
$l75 = 0.0;
$l76 = 0.0;
$l77 = 0;
$l78 = 0;
$l79 = 0.0;
$l80 = 0.0;
$l81 = 0.0;
$l82 = 0.0;
$l83 = 0.0;
$l84 = 0;
$l85 = 0.0;
$l86 = 0.0;
$l19 = ($__bloodpdfEngineG0 - 4016) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l19;
$l20 = 0;
$l21 = 0;
$l22 = $l9 & 1;
if (($l22)) { goto B71; }
$l20 = 0;
$l21 = 0;
$l23 = (namespace\__loadI64($l0 + 736));
if ((($l23 === 0))) { goto B71; }
$l20 = ((($l23 ^ \PHP_INT_MIN) < (2048 ^ \PHP_INT_MIN))) ? $l23 : 2048;
$l21 = ((F271::run($l20, 24, 1856675299)) & 0xFFFFFFFF);
$l24 = $l21;
$l23 = $l20;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
namespace\__storeI32($l24, 4294967295);
namespace\__storeI64((($l24 + 8) & 0xFFFFFFFF), 0);
namespace\__storeI64((($l24 + 16) & 0xFFFFFFFF), 0);
$l24 = ($l24 + 24) & 0xFFFFFFFF;
$l23 = (\is_int($v64 = $l23 + -1) ? $v64 : namespace\__add64($l23, -1));
if (((((int)(($l23 === 0))) === 0))) { continue 1; }
break;
}
B71:
namespace\__zero24($l19 + 648);
$l25 = ($l2 + 8) & 0xFFFFFFFF;
$l26 = ($l13 + 1) & 0xFFFFFFFF;
$l27 = ($l0 + 2496) & 0xFFFFFFFF;
$l28 = ((($l19 + 608) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l29 = (namespace\__loadI32($l17));
$l30 = (namespace\__loadI64($l17 + 8));
$l31 = (namespace\__loadI32($l16));
$l32 = ((($l19 + 536) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l33 = (namespace\__loadI32($l18));
$l34 = (namespace\__loadI64($l18 + 8));
$l35 = (namespace\__loadI64($l16 + 8));
$l36 = ($l0 + 4400) & 0xFFFFFFFF;
$l37 = ($l0 + 1584) & 0xFFFFFFFF;
$l38 = ($l0 + 1712) & 0xFFFFFFFF;
$l39 = 0;
$l40 = 0;
$l41 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l18 = ($l25 + (namespace\__mul32((($l39 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l24 = $l18;
if ((($l3 === $l39))) { goto B129; }
$l18 = ($l24 + 40) & 0xFFFFFFFF;
$l39 = (\is_int($v64 = $l39 + 1) ? $v64 : namespace\__add64($l39, 1));
$l42 = (namespace\__loadI64($l24));
if ((($l42 === 0))) { continue 1; }
break;
}
if ((((($l9 & $l41) & 1) === 0))) { goto B143; }
if (((((int)(($l20 === 0))) === 0))) { goto B125; }
goto B124;
B143:
$l43 = (int)(($l35 === 0));
if ((($l43 === 0))) { goto B151; }
$l44 = 0;
$l45 = 0;
goto B150;
B151:
$l44 = ((namespace\f272($l35, 4, 1856675299)) & 0xFFFFFFFF);
$l45 = ((namespace\f272($l35, 8, 1856675299)) & 0xFFFFFFFF);
B150:
$l46 = ($l22) ? 1 : $l42;
$l41 = $l9 | $l41;
$l47 = (namespace\__loadI32((($l24 + 4294967288) & 0xFFFFFFFF)));
$l23 = 0;
$l48 = $l42;
$l49 = $l40;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l23 === $l46))) { goto B174; }
if ((($l42 === $l23))) { goto B178; }
$l50 = (\is_int($v64 = $l40 + $l23) ? $v64 : namespace\__add64($l40, $l23));
if (((($l50 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B181; }
$l51 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
$l52 = (\is_int($v64 = $l42 - $l23) ? $v64 : namespace\__sub64($l42, $l23));
$l53 = ($l47 + (((($l23 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l53 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l54 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l55 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l23 = $l55;
if ((($l23 === $l54))) { goto B173; }
$l55 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
if (($addr = $l53) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l24 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (namespace\__mul32((($l23 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
if (($addr = $l24 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l2 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l23 = $l2;
if ((!(($l23 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { continue 1; }
if (($addr = $l24 + 25) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l56 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l24 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l57 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l24 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l58 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l24) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l18 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l24 + 22) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$l59 = (\unpack('v', $__bloodpdfEngineM, $addr)[1]);
$l60 = $l59 & 65535;
$l61 = ((($l52 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN))) ? $l52 : $l60;
if (($addr = $l24 + 20) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$l62 = (\unpack('v', $__bloodpdfEngineM, $addr)[1]);
if (((($l62 & 65535) === 1))) { goto B231; }
$l63 = (namespace\__loadI3216U($l24 + 26));
$l64 = (namespace\__loadI328U($l24 + 24));
$l65 = (namespace\__loadI32($l24 + 8));
$l24 = (namespace\f74(($l19 + 648) & 0xFFFFFFFF, 48, 1856675299));
namespace\__storeI64($l24 + 40, $l61);
namespace\__storeI64($l24 + 32, $l50);
namespace\__storeI3216($l24 + 26, $l63);
namespace\__storeI328($l24 + 25, $l56);
namespace\__storeI328($l24 + 24, $l64);
namespace\__storeI3216($l24 + 22, $l59);
namespace\__storeI3216($l24 + 20, $l62);
namespace\__storeI32($l24 + 16, $l57);
namespace\__storeI32($l24 + 12, $l58);
namespace\__storeI32($l24 + 8, $l65);
namespace\__storeI32($l24 + 4, $l2);
namespace\__storeI32($l24, $l18);
continue 1;
B231:
if (((($l56 & 1) === 0))) { goto B261; }
if (($l22)) { continue 1; }
if ((($l57 === 0))) { goto B260; }
$l66 = $l58;
if ((!(($l66 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B269; }
$l67 = (\is_int($v64 = $l57 + $l66) ? $v64 : namespace\__add64($l57, $l66));
$l68 = ((($l67 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l67 : $l5;
$l69 = ((($l66 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN))) ? $l68 : $l66;
$l70 = 0.0;
$l71 = $l66;
$l72 = 0.0;
$l73 = 0.0;
goto B268;
B269:
namespace\__fill($__bloodpdfEngineM, ($l19 + 608) & 0xFFFFFFFF, 0, 40);
goto B259;
B268:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l18 = ($l4 + (((($l71 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l67 = $l71;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l69 === $l67))) { goto B295; }
$l71 = (\is_int($v64 = $l67 + 1) ? $v64 : namespace\__add64($l67, 1));
$l24 = (namespace\__loadI32($l18));
if (((($l24 >= 0x80000000 ? $l24 - 0x100000000 : $l24) >= namespace\__s32(4294967295)))) { goto B304; }
$l56 = $l24 & 1073741823;
F939::run(($l19 + 200) & 0xFFFFFFFF, $l0, $l56, (int)((($l24 & 1073741824) === 0)));
$l74 = (namespace\__loadI64($l19 + 200));
if (((($l74 & 255) !== 1))) { goto B303; }
$l67 = (($l74 >> 32) & 4294967295);
$t48 = namespace\__loadI64($l0 + 736);
if (((($l67 ^ \PHP_INT_MIN) < ($t48 ^ \PHP_INT_MIN)))) { goto B315; }
namespace\f48(49552460, 55);
namespace\__trap();
B315:
$l24 = ((namespace\__loadI32($l0 + 728)) + (namespace\__mul32((($l67 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF;
$t51 = namespace\__loadI32($l24 + 2144);
$l67 = (namespace\__loadI64($l24 + 2152));
F879::run(($l19 + 176) & 0xFFFFFFFF, $l0, $l24, (($l67 === 0)) ? 1299392 : $t51, $l67, $l56);
namespace\__storeI64($l19 + 3960, (namespace\__loadI64($l19 + 192)));
namespace\__storeI64($l19 + 3952, (namespace\__loadI64($l19 + 184)));
namespace\__storeI64($l19 + 3944, (namespace\__loadI64($l19 + 176)));
F1622::run(($l19 + 3904) & 0xFFFFFFFF, $l1, $l24, ($l19 + 3944) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l19 + 3960)) < 1))) { goto B336; }
namespace\f64(($l19 + 3944) & 0xFFFFFFFF);
B336:
$l75 = (namespace\__loadF64($l19 + 3904));
if ((($l73 > $l75))) { goto B342; }
if ((($l75 != $l75))) { goto B342; }
if ((($l73 == $l75))) { goto B349; }
$l73 = $l75;
goto B342;
B349:
$l73 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l75))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1];
B342:
$l75 = (namespace\__loadF64($l19 + 3912));
$l76 = $l70 + $l75;
$l24 = (F1206::run((namespace\__loadI328U($l24 + 3035)))) & 1;
$l70 = ($l24) ? $l76 : (0.0);
$l75 = ($l24) ? $l76 : $l75;
goto B289;
B304:
$t65 = namespace\__loadI64($l0 + 2648);
$l74 = $l24;
if ((!(($l74 ^ \PHP_INT_MIN) < ($t65 ^ \PHP_INT_MIN)))) { goto B294; }
$t69 = ((namespace\__loadI328U((((((namespace\__loadI32($l0 + 2640)) + ((($l24 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF))) + 4294967295) & 0xFFFFFFFF;
if ($t69 === 0) { goto B296; } elseif ($t69 === 1) { goto B302; } else { goto B303; }
B303:
$l67 = (\is_int($v64 = $l67 + 1) ? $v64 : namespace\__add64($l67, 1));
$l18 = ($l18 + 4) & 0xFFFFFFFF;
continue 1;
B302:
break;
}
F527::run(($l19 + 264) & 0xFFFFFFFF, $l27, $l24);
$l74 = (namespace\__loadI64($l19 + 264));
if (((($l74 & 255) === 1))) { goto B291; }
if ((((namespace\__loadI64($l0 + 736)) === 0))) { goto B293; }
$l18 = (namespace\__loadI32($l0 + 728));
goto B290;
B296:
$l18 = 0;
$t75 = namespace\__loadI64($l0 + 2432);
if ((!(($l74 ^ \PHP_INT_MIN) < ($t75 ^ \PHP_INT_MIN)))) { goto B395; }
$l18 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l24 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B395:
$t79 = namespace\__loadI64($l0 + 736);
if ((!(($l18 ^ \PHP_INT_MIN) < ($t79 ^ \PHP_INT_MIN)))) { goto B292; }
$l56 = (namespace\__loadI32($l0 + 728));
F872::run(($l19 + 280) & 0xFFFFFFFF, $l27, $l24);
$l67 = (namespace\__loadI64($l19 + 296));
namespace\__storeI64($l19 + 3984, $l67);
$l74 = (namespace\__loadI64($l19 + 288));
namespace\__storeI64($l19 + 3976, $l74);
namespace\__storeI32($l19 + 3972, (namespace\__loadI32($l19 + 284)));
$l57 = (namespace\__loadI32($l19 + 280));
namespace\__storeI32($l19 + 3968, $l57);
$l56 = ((($l56 + ((($l18 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF;
if (((((F1206::run((namespace\__loadI328U($l56)))) & 1) === 0))) { goto B424; }
if ((($l67 >= 1))) { goto B423; }
goto B421;
B424:
$l18 = (int)(($l67 < -6917529027641081856));
$l74 = namespace\__add64((($l18) ? (((($l67 >> 56) & 255)) & 31) : $l74), -2);
if ((((1 ^ \PHP_INT_MIN) < ($l74 ^ \PHP_INT_MIN)))) { goto B422; }
$t91 = ($l74 & 0xFFFFFFFF);
if ($t91 === 0) { goto B439; } elseif ($t91 === 1) { goto B438; } else { goto B439; }
B439:
if ((((namespace\__loadI3216U((($l18) ? (($l19 + 3968) & 0xFFFFFFFF) : $l57))) !== 29282))) { goto B422; }
if ((($l67 >= 1))) { goto B423; }
goto B421;
B438:
if (((namespace\f21(($l18) ? (($l19 + 3968) & 0xFFFFFFFF) : $l57, 1054204, 3)))) { goto B422; }
if ((($l67 < 1))) { goto B421; }
B423:
namespace\f64(($l19 + 3968) & 0xFFFFFFFF);
goto B421;
B422:
$l57 = (F1232::run(($l19 + 3968) & 0xFFFFFFFF));
if ((($l67 < 1))) { goto B461; }
namespace\f64(($l19 + 3968) & 0xFFFFFFFF);
B461:
$l18 = 0;
if (((($l57 & 1) === 0))) { goto B420; }
B421:
$l18 = (int)(((namespace\__loadI328U($l56)) !== 0));
B420:
F943::run(($l19 + 3824) & 0xFFFFFFFF, $l0, $l1, $l24, $l26);
$l75 = (namespace\__loadF64($l19 + 3824));
if ((($l73 > $l75))) { goto B474; }
if ((($l75 != $l75))) { goto B474; }
if ((($l73 == $l75))) { goto B481; }
$l73 = $l75;
goto B474;
B481:
$l73 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l75))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1];
B474:
$l75 = (namespace\__loadF64($l19 + 3832));
$l76 = $l70 + $l75;
$l70 = ($l18) ? $l76 : (0.0);
$l75 = ($l18) ? $l76 : $l75;
goto B289;
B295:
$l75 = $l73;
if ((($l73 > $l72))) { goto B497; }
$l75 = $l73;
if ((($l72 != $l72))) { goto B497; }
if ((($l73 == $l72))) { goto B503; }
$l75 = $l72;
goto B497;
B503:
$l75 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1];
B497:
namespace\__storeI64($l28, 0);
namespace\__storeI64($l28 + 8, 0);
namespace\__storeI328($l28 + 16, 0);
namespace\__storeF64($l19 + 616, $l75);
namespace\__storeF64($l19 + 608, $l73);
goto B259;
B294:
namespace\f48(49552460, 109);
namespace\__trap();
B293:
namespace\f48(49552460, 137);
namespace\__trap();
B292:
namespace\f48(49552460, 187);
namespace\__trap();
B291:
$l18 = 0;
$t110 = namespace\__loadI64($l0 + 2432);
$l74 = (($l74 >> 32) & 4294967295);
if ((!(($l74 ^ \PHP_INT_MIN) < ($t110 ^ \PHP_INT_MIN)))) { goto B528; }
$l18 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (((($l74 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B528:
$t114 = namespace\__loadI64($l0 + 736);
if (((($l18 ^ \PHP_INT_MIN) < ($t114 ^ \PHP_INT_MIN)))) { goto B537; }
namespace\f48(49552460, 127);
namespace\__trap();
B537:
$l18 = ((namespace\__loadI32($l0 + 728)) + ((($l18 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
B290:
namespace\__copy($__bloodpdfEngineM, ($l19 + 696) & 0xFFFFFFFF, $l18, 3128);
F136::run(($l19 + 696) & 0xFFFFFFFF);
$l18 = (namespace\__loadI328U($l19 + 3751));
F517::run(($l19 + 240) & 0xFFFFFFFF, $l27, $l24);
namespace\__storeI64($l19 + 688, (namespace\__loadI64($l19 + 256)));
namespace\__storeI64($l19 + 680, (namespace\__loadI64($l19 + 248)));
namespace\__storeI64($l19 + 672, (namespace\__loadI64($l19 + 240)));
F1623::run(($l19 + 216) & 0xFFFFFFFF, ($l19 + 672) & 0xFFFFFFFF, $l18, (int)(($l67 === $l66)), (int)(($l71 === $l68)));
$l67 = (namespace\__loadI64($l19 + 232));
$l74 = (namespace\__loadI64($l19 + 224));
$l24 = (namespace\__loadI32($l19 + 220));
$l18 = (namespace\__loadI32($l19 + 216));
if ((((namespace\__loadI64($l19 + 688)) < 1))) { goto B567; }
namespace\f64(($l19 + 672) & 0xFFFFFFFF);
B567:
namespace\__storeI64($l19 + 4008, $l67);
namespace\__storeI64($l19 + 4000, $l74);
namespace\__storeI32($l19 + 3996, $l24);
namespace\__storeI32($l19 + 3992, $l18);
F1545::run(($l19 + 3864) & 0xFFFFFFFF, $l1, ($l19 + 3992) & 0xFFFFFFFF, ($l19 + 696) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l19 + 4008)) < 1))) { goto B578; }
namespace\f64(($l19 + 3992) & 0xFFFFFFFF);
B578:
namespace\f854(($l19 + 696) & 0xFFFFFFFF);
$l75 = (namespace\__loadF64($l19 + 3864));
if ((($l73 > $l75))) { goto B585; }
if ((($l75 != $l75))) { goto B585; }
if ((($l73 == $l75))) { goto B592; }
$l73 = $l75;
goto B585;
B592:
$l73 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l75))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1];
B585:
$t133 = namespace\__loadF64($l19 + 3872);
$l75 = $l70 + $t133;
$l70 = $l75;
B289:
if ((($l72 > $l75))) { continue 1; }
if ((($l75 != $l75))) { continue 1; }
$l72 = (($l72 == $l75)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l75))[1]) & (\unpack('q', \pack('e', $l72))[1]))))[1]) : $l75;
continue 1;
}
B261:
$l56 = 0;
if (($addr = $l0 + 2432) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t136 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l77 = $l18;
if ((!(($l77 ^ \PHP_INT_MIN) < ($t136 ^ \PHP_INT_MIN)))) { goto B613; }
if (($addr = $l0 + 2424) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l56 = (namespace\__loadI32((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (($l18 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B613:
if (($addr = $l0 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t140 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l78 = $l56;
if ((!(($l78 ^ \PHP_INT_MIN) < ($t140 ^ \PHP_INT_MIN)))) { goto B650; }
if (($addr = $l0 + 728) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l24 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l56 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F143::run(($l19 + 576) & 0xFFFFFFFF, $l24, $l6);
if (($addr = $l24 + 2744) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t143 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t144 = namespace\__loadI328U((($l24 + 2756) & 0xFFFFFFFF));
$l79 = (F942::run($t143, $t144));
if (($addr = $l24 + 2712) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t146 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t147 = namespace\__loadI328U((($l24 + 2724) & 0xFFFFFFFF));
$l80 = (F942::run($t146, $t147));
$l76 = $l79 + $l80;
$l81 = $l76 * (0.5);
$l59 = 0;
$l73 = $l76;
$l57 = 0;
$l58 = $l8 & 1;
if ((($l58 === 0))) { goto B675; }
$l73 = $l81;
$l57 = 0;
if (($addr = $l12) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) === 0))) { goto B675; }
if ((!namespace\__ltu64(((\is_int($v64 = $l50 + $l61) ? $v64 : namespace\__add64($l50, $l61))), $l50))) { goto B685; }
namespace\f45(928337649, 316);
namespace\__trap();
B685:
if (($addr = $l12 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l71 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l74 = (\is_int($v64 = $l71 + 1) ? $v64 : namespace\__add64($l71, 1));
if ((($l74 === 0))) { goto B638; }
if (($addr = $l12 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l67 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l60 = namespace\__add64($l49, (((($l48 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN))) ? $l48 : $l60));
$l68 = ((($l67 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN))) ? $l67 : $l60;
$l73 = 0.0;
$l66 = $l50;
$l70 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l61 = ((($l68 ^ \PHP_INT_MIN) < ($l66 ^ \PHP_INT_MIN))) ? $l66 : $l68;
$l67 = $l66;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l61 === $l67))) { goto B709; }
if (((($l71 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B714; }
namespace\f20(($l19 + 448) & 0xFFFFFFFF, $l67, 0, $l74, 0);
if (($addr = $l19 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((int)(((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) === 0))) { goto B649; }
if (($addr = $l19 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l69 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l60 = (\is_int($v64 = $l69 + $l23) ? $v64 : namespace\__add64($l69, $l23));
if (((($l60 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN)))) { goto B648; }
if (($addr = $l12 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t162 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l60 ^ \PHP_INT_MIN) < ($t162 ^ \PHP_INT_MIN)))) { goto B647; }
if (($addr = $l12 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l75 = (F946::run(((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (namespace\__mul32((($l60 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF));
if ((($l73 > $l75))) { goto B714; }
if ((($l75 != $l75))) { goto B714; }
if ((($l73 == $l75))) { goto B740; }
$l73 = $l75;
goto B714;
B740:
$l73 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l75))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1];
B714:
$l67 = (\is_int($v64 = $l67 + 1) ? $v64 : namespace\__add64($l67, 1));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
namespace\f20(($l19 + 432) & 0xFFFFFFFF, $l66, 0, $l74, 0);
if (($addr = $l19 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((int)(((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) === 0))) { goto B646; }
if (($addr = $l19 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l60 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l61 = (\is_int($v64 = $l60 + $l23) ? $v64 : namespace\__add64($l60, $l23));
if (((($l61 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN)))) { goto B645; }
$l60 = (\is_int($v64 = $l61 + 1) ? $v64 : namespace\__add64($l61, 1));
if ((($l60 === 0))) { goto B644; }
if (($addr = $l12 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t175 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l60 ^ \PHP_INT_MIN) < ($t175 ^ \PHP_INT_MIN)))) { goto B643; }
$l66 = $l67;
if (($addr = $l12 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l75 = (F946::run(((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (namespace\__mul32((($l60 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF));
if ((($l70 > $l75))) { continue 1; }
$l66 = $l67;
if ((($l75 != $l75))) { continue 1; }
$l70 = (($l70 == $l75)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l75))[1]) & (\unpack('q', \pack('e', $l70))[1]))))[1]) : $l75;
$l66 = $l67;
continue 1;
B709:
break;
}
$l73 = ($l70 + $l73) * (0.5);
$l57 = 1;
B675:
if (($addr = $l19 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t181 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t182 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l75 = $l73 + ($t181 + $t182);
$l70 = 0.0;
if (($addr = $l24 + 1512) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 2))) { goto B797; }
$l72 = 0.0;
goto B796;
B797:
namespace\f552(($l19 + 416) & 0xFFFFFFFF, ($l24 + 1496) & 0xFFFFFFFF, $l6);
$l72 = 0.0;
if (($addr = $l19 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 1))) { goto B796; }
$t187 = namespace\__loadI64($l19 + 424);
$l72 = \unpack('e', \pack('q', $t187))[1];
$l72 = ((namespace\__loadI328U($l24 + 3037))) ? $l72 : ($l75 + $l72);
$l59 = 1;
B796:
$l62 = 0;
if (($addr = $l24 + 1536) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) === 2))) { goto B818; }
namespace\f552(($l19 + 400) & 0xFFFFFFFF, ($l24 + 1520) & 0xFFFFFFFF, $l6);
if (($addr = $l19 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 1))) { goto B818; }
$t193 = namespace\__loadI64($l19 + 408);
$l70 = \unpack('e', \pack('q', $t193))[1];
$l70 = ((namespace\__loadI328U($l24 + 3037))) ? $l70 : ($l75 + $l70);
$l62 = 1;
B818:
if ((($l22 === 0))) { goto B834; }
$t196 = namespace\__loadI64($l14 + 8);
if ((!(($l23 ^ \PHP_INT_MIN) < ($t196 ^ \PHP_INT_MIN)))) { goto B642; }
$t198 = namespace\__loadI32($l14);
$l63 = ($l2 << (4 & 31)) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($t198 + $l63) & 0xFFFFFFFF))))) { continue 1; }
$t201 = namespace\__loadI64($l15 + 8);
if ((!(($l23 ^ \PHP_INT_MIN) < ($t201 ^ \PHP_INT_MIN)))) { goto B641; }
if (((namespace\__loadI328U((((namespace\__loadI32($l15)) + $l63) & 0xFFFFFFFF))))) { continue 1; }
B834:
if (($addr = $l24 + 1464) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 2))) { goto B635; }
$l82 = (namespace\__loadF64($l24 + 1456));
if (((((int)(($l82 > (0.0)))) === 0))) { goto B635; }
$l67 = (namespace\__loadI64($l14 + 8));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l67 ^ \PHP_INT_MIN)))) { goto B640; }
$l63 = (namespace\__loadI32($l14));
$l64 = ($l2 << (4 & 31)) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($l63 + $l64) & 0xFFFFFFFF))))) { goto B634; }
if (((((int)(((namespace\__loadI64($l14 + 16)) === 0))) === 0))) { goto B871; }
namespace\__store24($l19 + 696, 0, $l67, $l63);
F948::run(($l19 + 696) & 0xFFFFFFFF, $l67, $l67, 1856675299);
$l63 = (namespace\__loadI32($l19 + 696));
$l67 = (namespace\__loadI64($l19 + 704));
namespace\__store24($l14, (namespace\__loadI64($l19 + 712)), $l67, $l63);
B871:
$l63 = ($l63 + $l64) & 0xFFFFFFFF;
namespace\__storeF64($l63 + 8, $l82);
namespace\__storeI64($l63, 1);
if (((namespace\__loadI328U($l24 + 3037)))) { goto B634; }
if ((!(($l23 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN)))) { goto B639; }
$l63 = ($l33 + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l82 = (namespace\__loadF64($l63));
if ((($l82 > $l75))) { goto B637; }
if ((($l75 != $l75))) { goto B637; }
$l83 = $l75;
if ((($l82 != $l75))) { goto B636; }
$l83 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l75))[1]) & (\unpack('q', \pack('e', $l82))[1]))))[1];
goto B636;
B650:
namespace\f48(928337649, 274);
namespace\__trap();
B649:
namespace\f45(928337649, 348);
namespace\__trap();
B648:
namespace\f45(928337649, 347);
namespace\__trap();
B647:
namespace\f48(928337649, 343);
namespace\__trap();
B646:
namespace\f45(928337649, 369);
namespace\__trap();
B645:
namespace\f45(928337649, 368);
namespace\__trap();
B644:
namespace\f45(928337649, 367);
namespace\__trap();
B643:
namespace\f48(928337649, 363);
namespace\__trap();
B642:
namespace\f48(928337649, 450);
namespace\__trap();
B641:
namespace\f48(928337649, 454);
namespace\__trap();
B640:
namespace\f48(928337649, 475);
namespace\__trap();
B639:
namespace\f48(928337649, 497);
namespace\__trap();
B638:
namespace\f45(928337649, 323);
namespace\__trap();
B637:
$l83 = $l82;
B636:
namespace\__storeF64($l63, $l83);
goto B634;
B635:
namespace\f552(($l19 + 384) & 0xFFFFFFFF, ($l24 + 1448) & 0xFFFFFFFF, $l6);
if (($addr = $l19 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 1))) { goto B958; }
$t229 = namespace\__loadI64($l19 + 392);
$l82 = \unpack('e', \pack('q', $t229))[1];
$l82 = ((namespace\__loadI328U($l24 + 3037))) ? $l82 : ($l75 + $l82);
if ((($l62 === 0))) { goto B957; }
if ((($l82 < $l70))) { goto B957; }
if ((($l70 != $l70))) { goto B957; }
$l83 = $l70;
if ((($l82 != $l70))) { goto B956; }
$l83 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l70))[1]) | (\unpack('q', \pack('e', $l82))[1]))))[1];
goto B956;
B958:
F1624::run(($l19 + 368) & 0xFFFFFFFF, $l27, $l18);
if (($addr = $l19 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 1))) { goto B980; }
F1625::run(($l19 + 352) & 0xFFFFFFFF, $l27, $l18, 1247696);
if (($addr = $l19 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 1))) { goto B634; }
$t239 = namespace\__loadI64($l19 + 360);
$l82 = \unpack('e', \pack('q', $t239))[1];
$l82 = ((namespace\__loadI328U($l24 + 3037))) ? $l82 : ($l75 + $l82);
if ((($l62 === 0))) { goto B995; }
if ((($l82 < $l70))) { goto B995; }
if ((($l70 != $l70))) { goto B995; }
$l83 = $l70;
if ((($l82 != $l70))) { goto B994; }
$l83 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l70))[1]) | (\unpack('q', \pack('e', $l82))[1]))))[1];
goto B994;
B995:
$l83 = $l82;
B994:
if ((($l59 === 0))) { goto B1011; }
if ((($l83 > $l72))) { goto B1011; }
if ((($l72 != $l72))) { goto B1011; }
$l82 = $l72;
if ((($l83 != $l72))) { goto B1010; }
$l82 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l83))[1]))))[1];
goto B1010;
B1011:
$l82 = $l83;
B1010:
if ((($l22 === 0))) { goto B1026; }
if (((((int)(($l82 >= (0.0)))) === 0))) { goto B634; }
B1026:
$l67 = (namespace\__loadI64($l15 + 8));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l67 ^ \PHP_INT_MIN)))) { goto B1032; }
$l63 = (namespace\__loadI32($l15));
$l64 = ($l2 << (4 & 31)) & 0xFFFFFFFF;
$l65 = ($l63 + $l64) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l65)))) { goto B1038; }
$l83 = 0.0;
goto B1037;
B1038:
$l83 = (namespace\__loadF64($l65 + 8));
B1037:
if ((($l83 > $l82))) { goto B1052; }
if ((($l82 != $l82))) { goto B1052; }
if ((($l83 == $l82))) { goto B1057; }
$l83 = $l82;
goto B1052;
B1057:
$l83 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l82))[1]) & (\unpack('q', \pack('e', $l83))[1]))))[1];
B1052:
if ((((namespace\__loadI64($l15 + 16)) !== 0))) { goto B1065; }
namespace\__store24($l19 + 696, 0, $l67, $l63);
F948::run(($l19 + 696) & 0xFFFFFFFF, $l67, $l67, 1856675299);
$l63 = (namespace\__loadI32($l19 + 696));
$l67 = (namespace\__loadI64($l19 + 704));
namespace\__store24($l15, (namespace\__loadI64($l19 + 712)), $l67, $l63);
B1065:
$l63 = ($l63 + $l64) & 0xFFFFFFFF;
namespace\__storeF64($l63 + 8, $l83);
namespace\__storeI64($l63, 1);
goto B634;
B1032:
namespace\f48(928337649, 642);
namespace\__trap();
B980:
$l67 = (namespace\__loadI64($l14 + 8));
if (((($l23 ^ \PHP_INT_MIN) < ($l67 ^ \PHP_INT_MIN)))) { goto B1092; }
namespace\f48(928337649, 570);
namespace\__trap();
B1092:
$l63 = (namespace\__loadI32($l14));
$l64 = ($l2 << (4 & 31)) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($l63 + $l64) & 0xFFFFFFFF))))) { goto B634; }
$l71 = (namespace\__loadI64($l19 + 376));
if (((((int)(((namespace\__loadI64($l14 + 16)) === 0))) === 0))) { goto B1108; }
namespace\__store24($l19 + 696, 0, $l67, $l63);
F948::run(($l19 + 696) & 0xFFFFFFFF, $l67, $l67, 1856675299);
$l63 = (namespace\__loadI32($l19 + 696));
$l67 = (namespace\__loadI64($l19 + 704));
namespace\__store24($l14, (namespace\__loadI64($l19 + 712)), $l67, $l63);
B1108:
$l63 = ($l63 + $l64) & 0xFFFFFFFF;
namespace\__storeI64($l63 + 8, $l71);
namespace\__storeI64($l63, 1);
if (((namespace\__loadI328U($l24 + 3037)))) { goto B634; }
if ((!(($l23 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN)))) { goto B1135; }
$l63 = ($l33 + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l82 = (namespace\__loadF64($l63));
if ((($l82 > $l75))) { goto B1134; }
if ((($l75 != $l75))) { goto B1134; }
$l83 = $l75;
if ((($l82 != $l75))) { goto B1133; }
$l83 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l75))[1]) & (\unpack('q', \pack('e', $l82))[1]))))[1];
goto B1133;
B1135:
namespace\f48(928337649, 590);
namespace\__trap();
B1134:
$l83 = $l82;
B1133:
namespace\__storeF64($l63, $l83);
goto B634;
B957:
$l83 = $l82;
B956:
if ((($l59 === 0))) { goto B1162; }
if ((($l83 > $l72))) { goto B1162; }
if ((($l72 != $l72))) { goto B1162; }
$l82 = $l72;
if ((($l83 != $l72))) { goto B1161; }
$l82 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l83))[1]))))[1];
goto B1161;
B1162:
$l82 = $l83;
B1161:
if ((($l22 === 0))) { goto B1177; }
if (((((int)(($l82 >= (0.0)))) === 0))) { goto B634; }
B1177:
$l67 = (namespace\__loadI64($l15 + 8));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l67 ^ \PHP_INT_MIN)))) { goto B633; }
$l63 = (namespace\__loadI32($l15));
$l64 = ($l2 << (4 & 31)) & 0xFFFFFFFF;
$l65 = ($l63 + $l64) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l65)))) { goto B1188; }
$l83 = 0.0;
goto B1187;
B1188:
$l83 = (namespace\__loadF64($l65 + 8));
B1187:
if ((($l83 > $l82))) { goto B1202; }
if ((($l82 != $l82))) { goto B1202; }
if ((($l83 == $l82))) { goto B1207; }
$l83 = $l82;
goto B1202;
B1207:
$l83 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l82))[1]) & (\unpack('q', \pack('e', $l83))[1]))))[1];
B1202:
if ((((namespace\__loadI64($l15 + 16)) !== 0))) { goto B1215; }
namespace\__store24($l19 + 696, 0, $l67, $l63);
F948::run(($l19 + 696) & 0xFFFFFFFF, $l67, $l67, 1856675299);
$l63 = (namespace\__loadI32($l19 + 696));
$l67 = (namespace\__loadI64($l19 + 704));
namespace\__store24($l15, (namespace\__loadI64($l19 + 712)), $l67, $l63);
B1215:
$l63 = ($l63 + $l64) & 0xFFFFFFFF;
namespace\__storeF64($l63 + 8, $l83);
namespace\__storeI64($l63, 1);
B634:
if (($l22)) { continue 1; }
$l63 = ($l44 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l63) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\unpack('V', $__bloodpdfEngineM, $addr)[1]))) { goto B1240; }
namespace\__storeI32($l63, $l56);
namespace\__storeF64((($l45 + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l75);
B1240:
if ((($l13 > 48))) { goto B625; }
if ((!(($l78 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B625; }
if (($addr = $l24 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 14))) { goto B625; }
if (($addr = $l24 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B625; }
if (($addr = $l24 + 3055) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B625; }
if (($addr = $l24 + 3053) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B625; }
if (($addr = $l24 + 3067) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B625; }
if (($addr = $l24 + 3062) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B625; }
if (($addr = $l37) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B625; }
if (($addr = $l38) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B625; }
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l67 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l77 ^ \PHP_INT_MIN) < ($l67 ^ \PHP_INT_MIN)))) { goto B625; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l64 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l63 = (namespace\__loadI32((((($l64 + ((($l18 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF)));
if ((($l63 === 4294967295))) { goto B625; }
if ((!(($l63 ^ \PHP_INT_MIN) < ($l67 ^ \PHP_INT_MIN)))) { goto B632; }
$l64 = ($l64 + ((($l63 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI32((($l64 + 8) & 0xFFFFFFFF))) !== 4294967295))) { goto B625; }
if ((((namespace\__loadI328U((($l64 + 26) & 0xFFFFFFFF))) !== 2))) { goto B625; }
F872::run(($l19 + 328) & 0xFFFFFFFF, $l27, $l18);
if (($addr = $l19 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l67 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeI64($l19 + 3840, $l67);
if (($addr = $l19 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l71 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeI64($l19 + 3832, $l71);
if (($addr = $l19 + 332) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI32($l19 + 3828, (\unpack('V', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l19 + 328) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l65 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeI32($l19 + 3824, $l65);
$l64 = 1;
$l84 = (int)(($l67 < -6917529027641081856));
if ((((($l84) ? (((($l67 >> 56) & 255)) & 31) : $l71) !== 2))) { goto B1325; }
$l64 = ($l84) ? (($l19 + 3824) & 0xFFFFFFFF) : $l65;
if (($addr = $l64) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('v', $__bloodpdfEngineM, $addr)[1]) === 25716))) { goto B1324; }
$l64 = (int)(((namespace\__loadI3216U($l64)) !== 26740));
B1325:
if ((($l67 < 1))) { goto B1337; }
namespace\f64(($l19 + 3824) & 0xFFFFFFFF);
B1337:
if ((($l64 === 0))) { goto B1323; }
goto B625;
B1324:
if ((($l67 < 1))) { goto B1323; }
namespace\f64(($l19 + 3824) & 0xFFFFFFFF);
B1323:
F517::run(($l19 + 304) & 0xFFFFFFFF, $l27, $l63);
if (($addr = $l19 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l67 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeI64($l19 + 4008, $l67);
if (($addr = $l19 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l71 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeI64($l19 + 4000, $l71);
if (($addr = $l19 + 308) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI32($l19 + 3996, (\unpack('V', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l19 + 304) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l63 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeI32($l19 + 3992, $l63);
if (((((F1626::run(($l19 + 3992) & 0xFFFFFFFF)) & 1) === 0))) { goto B1367; }
$l64 = (int)(($l67 < -6917529027641081856));
$l60 = ($l64) ? (((($l67 >> 56) & 255)) & 31) : $l71;
if (((F1627::run(($l64) ? (($l19 + 3992) & 0xFFFFFFFF) : $l63, $l60)) & 1)) { goto B1366; }
B1367:
if ((($l67 < 1))) { goto B625; }
namespace\f64(($l19 + 3992) & 0xFFFFFFFF);
goto B625;
B1366:
$l18 = ($l21 + ((($l56 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l18) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l65 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((($l65 === 4294967295))) { goto B1383; }
if (($addr = $l18 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l85 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l18 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l83 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
goto B1382;
B1383:
$t358 = namespace\__loadI32($l24 + 1952);
$t359 = namespace\__loadI64((($l24 + 1960) & 0xFFFFFFFF));
$t360 = namespace\__loadI3216U($l24 + 3012);
$t361 = namespace\__loadI328U($l24 + 3049);
$t362 = namespace\__loadF64($l24 + 2960);
$l65 = (F1176::run($l1, $t358, $t359, $t360, $t361, $t362));
F143::run(($l19 + 696) & 0xFFFFFFFF, $l24, 0.0);
F144::run(($l19 + 3904) & 0xFFFFFFFF, $l24);
F551::run(($l19 + 3864) & 0xFFFFFFFF, $l24, 0.0);
$t364 = namespace\__loadF64($l19 + 720);
$t365 = namespace\__loadF64($l19 + 704);
$t366 = namespace\__loadF64($l19 + 3928);
$l75 = ($t364 + $t365) + $t366;
$l82 = 0.0;
$l83 = (namespace\__loadF64($l19 + 3888));
if (((((int)(($l83 >= (0.0)))) === 0))) { goto B1413; }
$l82 = $l83;
if ((($l83 != (0.0)))) { goto B1413; }
$l82 = 0.0;
B1413:
$t370 = namespace\__loadF64($l19 + 3912);
$l83 = $l75 + $t370;
$l75 = (namespace\__loadF64($l19 + 3872));
if (((((int)(($l75 >= (0.0)))) === 0))) { goto B1426; }
if ((($l75 != (0.0)))) { goto B1425; }
B1426:
$l75 = 0.0;
B1425:
namespace\__storeF64($l18 + 8, $l83);
namespace\__storeI32($l18, $l65);
$l85 = $l82 + $l75;
namespace\__storeF64($l18 + 16, $l85);
B1382:
$l75 = 0.0;
$l61 = 0;
$l82 = (F1628::run($l1, $l65, $l24, ($l19 + 3992) & 0xFFFFFFFF));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (($addr = $l19 + 3992) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t375 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 4008) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l69 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l84 = (int)(($l69 < -6917529027641081856));
$l63 = ($l84) ? (($l19 + 3992) & 0xFFFFFFFF) : $t375;
$l64 = ($l61 & 0xFFFFFFFF);
$l18 = ($l63 + $l64) & 0xFFFFFFFF;
$l67 = $l61;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l71 = $l67;
if ((($l60 === $l71))) { goto B1457; }
$l67 = (\is_int($v64 = $l71 + 1) ? $v64 : namespace\__add64($l71, 1));
if (($addr = $l18) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l56 = (\ord($__bloodpdfEngineM[$addr]));
$l18 = ($l18 + 1) & 0xFFFFFFFF;
if ((($l56 !== 32))) { continue 1; }
break;
}
if (((($l71 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN)))) { goto B631; }
if (($addr = $l19 + 4000) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t381 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l69 = ($l84) ? (((($l69 >> 56) & 255)) & 31) : $t381;
if (((($l69 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN)))) { goto B631; }
if ((($l61 === $l69))) { goto B1479; }
$t384 = namespace\__loadI328S((($l63 + $l64) & 0xFFFFFFFF));
if (((($t384 >= 0x80000000 ? $t384 - 0x100000000 : $t384) <= namespace\__s32(4294967231)))) { goto B630; }
B1479:
namespace\__storeI64($l19 + 3984, -5764607523034234880);
namespace\__storeI32($l19 + 3972, 0);
namespace\__storeI64($l19 + 3976, (\is_int($v64 = $l71 - $l61) ? $v64 : namespace\__sub64($l71, $l61)));
namespace\__storeI32($l19 + 3968, ($l63 + $l64) & 0xFFFFFFFF);
$l61 = $l67;
$l86 = (F1628::run($l1, $l65, $l24, ($l19 + 3968) & 0xFFFFFFFF));
if ((($l75 > $l86))) { continue 1; }
$l61 = $l67;
if ((($l86 != $l86))) { continue 1; }
$l75 = (($l75 == $l86)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l86))[1]) & (\unpack('q', \pack('e', $l75))[1]))))[1]) : $l86;
$l61 = $l67;
continue 1;
B1457:
break;
}
if ((($l61 === 0))) { goto B629; }
if (($addr = $l19 + 4000) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t390 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l67 = ($l84) ? (((($l69 >> 56) & 255)) & 31) : $t390;
if ((!(($l67 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN)))) { goto B628; }
namespace\f48(1278931429, 250);
namespace\__trap();
B633:
namespace\f48(928337649, 547);
namespace\__trap();
B632:
namespace\f48(1278931429, 84);
namespace\__trap();
B631:
namespace\f48(1278931429, 223);
namespace\__trap();
B630:
namespace\f52(1278931429, 223);
namespace\__trap();
B629:
if ((($l69 < 1))) { goto B1526; }
namespace\f64(($l19 + 3992) & 0xFFFFFFFF);
B1526:
$l75 = 0.0;
if (((((int)(($l82 >= (0.0)))) === 0))) { goto B627; }
$l75 = $l82;
if ((($l82 != (0.0)))) { goto B627; }
$l75 = 0.0;
goto B627;
B628:
if ((($l67 === $l61))) { goto B1540; }
$t396 = namespace\__loadI328S((($l63 + $l64) & 0xFFFFFFFF));
if (((($t396 >= 0x80000000 ? $t396 - 0x100000000 : $t396) <= namespace\__s32(4294967231)))) { goto B626; }
B1540:
namespace\__storeI64($l19 + 3960, -5764607523034234880);
namespace\__storeI32($l19 + 3948, 0);
namespace\__storeI64($l19 + 3952, (\is_int($v64 = $l67 - $l61) ? $v64 : namespace\__sub64($l67, $l61)));
namespace\__storeI32($l19 + 3944, ($l63 + $l64) & 0xFFFFFFFF);
$l86 = (F1628::run($l1, $l65, $l24, ($l19 + 3944) & 0xFFFFFFFF));
if (($addr = $l19 + 4008) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) < 1))) { goto B1553; }
namespace\f64(($l19 + 3992) & 0xFFFFFFFF);
B1553:
if ((($l75 > $l86))) { goto B627; }
if ((($l86 != $l86))) { goto B627; }
if ((($l75 == $l86))) { goto B1564; }
$l75 = $l86;
goto B627;
B1564:
$l75 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l86))[1]) & (\unpack('q', \pack('e', $l75))[1]))))[1];
B627:
$l75 = $l85 + ($l83 + $l75);
if (((((int)(($l82 >= (0.0)))) === 0))) { goto B1574; }
if ((($l82 != (0.0)))) { goto B1573; }
B1574:
$l82 = 0.0;
B1573:
namespace\__storeI328($l32 + 16, 0);
namespace\__storeI64($l32 + 8, 0);
namespace\__storeI64($l32, 0);
namespace\__storeF64($l19 + 536, $l75);
namespace\__storeF64($l19 + 544, $l85 + ($l83 + $l82));
goto B624;
B626:
namespace\f52(1278931429, 250);
namespace\__trap();
B625:
F1629::run(($l19 + 536) & 0xFFFFFFFF, $l0, $l1, $l18, $l13, 1);
B624:
if ((($l57 === 0))) { goto B1595; }
if (($addr = $l19 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t407 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l75 = $l73 + ($t407 - $l76);
if (((((int)(($l75 >= (0.0)))) === 0))) { goto B1598; }
if ((($l75 != (0.0)))) { goto B1594; }
B1598:
$l75 = 0.0;
goto B1594;
B1595:
$l83 = 0.0;
$l75 = 0.0;
if ((($l58 === 0))) { goto B1612; }
$l75 = 0.0;
if (($l2)) { goto B1612; }
$l75 = ($l10 - $l79) * (0.5);
if (((((int)(($l75 >= (0.0)))) === 0))) { goto B1618; }
if ((($l75 != (0.0)))) { goto B1612; }
B1618:
$l75 = 0.0;
B1612:
$l82 = ($l58) ? $l81 : (0.0);
if ((($l58 === 0))) { goto B1628; }
if ((namespace\__ltu64(((\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1))), $l35))) { goto B1628; }
$l83 = ($l11 - $l80) * (0.5);
if (((((int)(($l83 >= (0.0)))) === 0))) { goto B1633; }
if ((($l83 != (0.0)))) { goto B1628; }
B1633:
$l83 = 0.0;
B1628:
$l82 = (namespace\__loadF64($l19 + 536)) - $l82;
if (((((int)(($l82 >= (0.0)))) === 0))) { goto B1643; }
if ((($l82 != (0.0)))) { goto B1642; }
B1643:
$l82 = 0.0;
B1642:
$l75 = $l83 + ($l75 + $l82);
B1594:
$l75 = (($l75 <= (0.0))) ? $l75 : ((\ceil((($l75 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
if ((($l57 === 0))) { goto B1657; }
if (($addr = $l19 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t422 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l76 = $l73 + ($t422 - $l76);
goto B1656;
B1657:
$l76 = 0.0;
$l73 = 0.0;
if ((($l58 === 0))) { goto B1667; }
$l73 = 0.0;
if (($l2)) { goto B1667; }
$l73 = ($l10 - $l79) * (0.5);
if (((((int)(($l73 >= (0.0)))) === 0))) { goto B1673; }
if ((($l73 != (0.0)))) { goto B1667; }
B1673:
$l73 = 0.0;
B1667:
$l81 = ($l58) ? $l81 : (0.0);
if ((($l58 === 0))) { goto B1683; }
if ((namespace\__ltu64(((\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1))), $l35))) { goto B1683; }
$l76 = ($l11 - $l80) * (0.5);
if (((((int)(($l76 >= (0.0)))) === 0))) { goto B1688; }
if ((($l76 != (0.0)))) { goto B1683; }
B1688:
$l76 = 0.0;
B1683:
$t431 = namespace\__loadF64($l19 + 544);
$l76 = $l76 + ($l73 + ($t431 - $l81));
B1656:
$l73 = $l75;
if ((($l75 > $l76))) { goto B1701; }
$l73 = $l75;
if ((($l76 != $l76))) { goto B1701; }
if ((($l75 == $l76))) { goto B1707; }
$l73 = $l76;
goto B1701;
B1707:
$l73 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l76))[1]) & (\unpack('q', \pack('e', $l75))[1]))))[1];
B1701:
$l73 = (($l73 <= (0.0))) ? $l73 : ((\ceil((($l73 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
if ((($l59 === 0))) { goto B1720; }
if ((($l75 > $l72))) { goto B1719; }
if ((($l72 != $l72))) { goto B1719; }
$l76 = $l72;
if ((($l75 != $l72))) { goto B1718; }
$l76 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l75))[1]))))[1];
goto B1718;
B1720:
if (($l62)) { goto B1717; }
goto B1716;
B1719:
$l76 = $l75;
B1718:
if ((($l73 > $l72))) { goto B1740; }
if ((($l72 != $l72))) { goto B1740; }
$l75 = $l72;
if ((($l73 != $l72))) { goto B1739; }
$l75 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l72))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1];
goto B1739;
B1740:
$l75 = $l73;
B1739:
if (($l62)) { goto B1753; }
$l73 = $l75;
$l75 = $l76;
goto B1716;
B1753:
if ((($l72 > $l70))) { goto B1760; }
if ((($l70 != $l70))) { goto B1760; }
if ((($l72 != $l70))) { goto B1765; }
$l70 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l70))[1]) & (\unpack('q', \pack('e', $l72))[1]))))[1];
B1765:
$l73 = $l75;
$l75 = $l76;
goto B1717;
B1760:
$l73 = $l75;
$l75 = $l76;
$l70 = $l72;
B1717:
if ((($l75 < $l70))) { goto B1779; }
if ((($l70 != $l70))) { goto B1779; }
$l72 = $l70;
if ((($l75 != $l70))) { goto B1778; }
$l72 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l70))[1]) | (\unpack('q', \pack('e', $l75))[1]))))[1];
goto B1778;
B1779:
$l72 = $l75;
B1778:
if ((($l73 < $l70))) { goto B1792; }
if ((($l70 != $l70))) { goto B1792; }
if ((($l73 == $l70))) { goto B1797; }
$l73 = $l70;
goto B1792;
B1797:
$l73 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l70))[1]) | (\unpack('q', \pack('e', $l73))[1]))))[1];
B1792:
$l75 = $l72;
B1716:
$l18 = ($l2 << (3 & 31)) & 0xFFFFFFFF;
$l24 = ($l31 + $l18) & 0xFFFFFFFF;
if (($addr = $l24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l70 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if ((($l70 > $l75))) { goto B1807; }
if ((($l75 != $l75))) { goto B1807; }
if ((($l70 == $l75))) { goto B1817; }
$l70 = $l75;
goto B1807;
B1817:
$l70 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l75))[1]) & (\unpack('q', \pack('e', $l70))[1]))))[1];
B1807:
namespace\__storeF64($l24, $l70);
if ((!(($l23 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B1826; }
$l24 = ($l29 + $l18) & 0xFFFFFFFF;
if (($addr = $l24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l75 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if ((($l75 > $l73))) { goto B1829; }
if ((($l73 != $l73))) { goto B1829; }
if ((($l75 == $l73))) { goto B1838; }
$l75 = $l73;
goto B1829;
B1838:
$l75 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l73))[1]) & (\unpack('q', \pack('e', $l75))[1]))))[1];
B1829:
namespace\__storeF64($l24, $l75);
continue 1;
B1826:
namespace\f48(928337649, 881);
namespace\__trap();
B260:
F943::run(($l19 + 608) & 0xFFFFFFFF, $l0, $l1, $l18, $l13);
B259:
$l72 = 0.0;
if (((($l8 & 1) === 0))) { goto B1856; }
if ((((namespace\__loadI328U($l12)) === 0))) { goto B1856; }
if ((!namespace\__ltu64(((\is_int($v64 = $l50 + $l61) ? $v64 : namespace\__add64($l50, $l61))), $l50))) { goto B1862; }
namespace\f45(928337649, 167);
namespace\__trap();
B1862:
$l71 = (namespace\__loadI64($l12 + 64));
$l74 = (\is_int($v64 = $l71 + 1) ? $v64 : namespace\__add64($l71, 1));
if ((($l74 === 0))) { goto B177; }
$l67 = (namespace\__loadI64($l12 + 56));
$l60 = namespace\__add64($l49, (((($l48 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN))) ? $l48 : $l60));
$l68 = ((($l67 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN))) ? $l67 : $l60;
$l73 = 0.0;
$l66 = $l50;
$l70 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l61 = ((($l68 ^ \PHP_INT_MIN) < ($l66 ^ \PHP_INT_MIN))) ? $l66 : $l68;
$l67 = $l66;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l61 === $l67))) { goto B1884; }
if (((($l71 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B1889; }
namespace\f20(($l19 + 160) & 0xFFFFFFFF, $l67, 0, $l74, 0);
if (((((int)(((namespace\__loadI64($l19 + 168)) === 0))) === 0))) { goto B1855; }
$l69 = (namespace\__loadI64($l19 + 160));
$l60 = (\is_int($v64 = $l69 + $l23) ? $v64 : namespace\__add64($l69, $l23));
if (((($l60 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN)))) { goto B198; }
$t475 = namespace\__loadI64($l12 + 40);
if ((!(($l60 ^ \PHP_INT_MIN) < ($t475 ^ \PHP_INT_MIN)))) { goto B197; }
$l75 = (F946::run(((namespace\__loadI32($l12 + 32)) + (namespace\__mul32((($l60 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF));
if ((($l73 > $l75))) { goto B1889; }
if ((($l75 != $l75))) { goto B1889; }
if ((($l73 == $l75))) { goto B1911; }
$l73 = $l75;
goto B1889;
B1911:
$l73 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l75))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1];
B1889:
$l67 = (\is_int($v64 = $l67 + 1) ? $v64 : namespace\__add64($l67, 1));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
namespace\f20(($l19 + 144) & 0xFFFFFFFF, $l66, 0, $l74, 0);
if (((((int)(((namespace\__loadI64($l19 + 152)) === 0))) === 0))) { goto B196; }
$l60 = (namespace\__loadI64($l19 + 144));
$l61 = (\is_int($v64 = $l60 + $l23) ? $v64 : namespace\__add64($l60, $l23));
if (((($l61 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN)))) { goto B195; }
$l60 = (\is_int($v64 = $l61 + 1) ? $v64 : namespace\__add64($l61, 1));
if ((($l60 === 0))) { goto B194; }
$t488 = namespace\__loadI64($l12 + 40);
if ((!(($l60 ^ \PHP_INT_MIN) < ($t488 ^ \PHP_INT_MIN)))) { goto B193; }
$l66 = $l67;
$l75 = (F946::run(((namespace\__loadI32($l12 + 32)) + (namespace\__mul32((($l60 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF));
if ((($l70 > $l75))) { continue 1; }
$l66 = $l67;
if ((($l75 != $l75))) { continue 1; }
$l70 = (($l70 == $l75)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l75))[1]) & (\unpack('q', \pack('e', $l70))[1]))))[1]) : $l75;
$l66 = $l67;
continue 1;
B1884:
break;
}
$l72 = ($l70 + $l73) * (0.5);
B1856:
$l18 = ($l2 << (3 & 31)) & 0xFFFFFFFF;
$l24 = ($l31 + $l18) & 0xFFFFFFFF;
$l70 = (namespace\__loadF64($l24));
$l75 = (namespace\__loadF64($l19 + 608));
$l73 = $l72 + $l75;
$l73 = (($l73 <= (0.0))) ? $l73 : ((\ceil((($l73 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
if ((($l70 > $l73))) { goto B1956; }
if ((($l73 != $l73))) { goto B1956; }
if ((($l70 == $l73))) { goto B1969; }
$l70 = $l73;
goto B1956;
B1969:
$l70 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l73))[1]) & (\unpack('q', \pack('e', $l70))[1]))))[1];
B1956:
namespace\__storeF64($l24, $l70);
if ((!(($l23 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B192; }
$l24 = ($l29 + $l18) & 0xFFFFFFFF;
$l73 = (namespace\__loadF64($l24));
$l70 = (namespace\__loadF64($l19 + 616));
if ((($l75 > $l70))) { goto B1983; }
if ((($l70 != $l70))) { goto B1983; }
if ((($l75 == $l70))) { goto B1990; }
$l75 = $l70;
goto B1983;
B1990:
$l75 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l70))[1]) & (\unpack('q', \pack('e', $l75))[1]))))[1];
B1983:
$l75 = $l72 + $l75;
$l75 = (($l75 <= (0.0))) ? $l75 : ((\ceil((($l75 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
if ((($l73 > $l75))) { goto B1998; }
if ((($l75 != $l75))) { goto B1998; }
if ((($l73 == $l75))) { goto B2005; }
$l73 = $l75;
goto B1998;
B2005:
$l73 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l75))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1];
B1998:
namespace\__storeF64($l24, $l73);
continue 1;
B1855:
break;
}
namespace\f45(928337649, 199);
namespace\__trap();
B198:
namespace\f45(928337649, 198);
namespace\__trap();
B197:
namespace\f48(928337649, 194);
namespace\__trap();
B196:
namespace\f45(928337649, 220);
namespace\__trap();
B195:
namespace\f45(928337649, 219);
namespace\__trap();
B194:
namespace\f45(928337649, 218);
namespace\__trap();
B193:
namespace\f48(928337649, 214);
namespace\__trap();
B192:
namespace\f48(928337649, 253);
namespace\__trap();
B181:
namespace\f45(928337649, 81);
namespace\__trap();
B178:
namespace\f48(928337649, 76);
namespace\__trap();
B177:
namespace\f45(928337649, 174);
namespace\__trap();
B174:
if (($l22)) { goto B2055; }
if ((!((127 ^ \PHP_INT_MIN) < ($l42 ^ \PHP_INT_MIN)))) { goto B2055; }
$l23 = (namespace\__loadI64($l36));
if ((($l23 === 0))) { goto B2055; }
$l71 = ((($l23 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN))) ? $l23 : $l35;
$l23 = 0;
$l53 = 40;
$l56 = $l44;
$l57 = $l45;
$l18 = $l31;
$l2 = $l29;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l71 === $l23))) { goto B2055; }
$l24 = ((namespace\__loadI32($l0 + 4392)) + $l53) & 0xFFFFFFFF;
$l67 = (namespace\__loadI64((($l24 + 4294967272) & 0xFFFFFFFF)));
$t515 = namespace\__loadI64((($l24 + 4294967264) & 0xFFFFFFFF));
$l59 = (int)((((($l67 < -6917529027641081856)) ? (((($l67 >> 56) & 255)) & 31) : $t515) === 0));
if ((($l59 === 0))) { goto B2076; }
$l67 = (namespace\__loadI64($l24));
$t518 = namespace\__loadI64((($l24 + 4294967288) & 0xFFFFFFFF));
if (((((($l67 < -6917529027641081856)) ? (((($l67 >> 56) & 255)) & 31) : $t518) === 0))) { goto B2075; }
B2076:
$t520 = namespace\__loadI64($l0 + 736);
$l58 = (namespace\__loadI32($l56));
if ((!(($l58 ^ \PHP_INT_MIN) < ($t520 ^ \PHP_INT_MIN)))) { goto B2054; }
$l58 = ((namespace\__loadI32($l0 + 728)) + ((($l58 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l75 = (namespace\__loadF64($l57));
if (($l59)) { goto B2100; }
F1545::run(($l19 + 696) & 0xFFFFFFFF, $l1, ($l24 + 4294967256) & 0xFFFFFFFF, $l58);
$l70 = (namespace\__loadF64($l18));
$t527 = namespace\__loadF64($l19 + 696);
$l73 = $l75 + $t527;
$l73 = (($l73 <= (0.0))) ? $l73 : ((\ceil((($l73 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
if ((($l70 > $l73))) { goto B2104; }
if ((($l73 != $l73))) { goto B2104; }
if ((($l70 == $l73))) { goto B2114; }
$l70 = $l73;
goto B2104;
B2114:
$l70 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l73))[1]) & (\unpack('q', \pack('e', $l70))[1]))))[1];
B2104:
namespace\__storeF64($l18, $l70);
if ((!(($l23 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B2053; }
$l70 = (namespace\__loadF64($l2));
$t533 = namespace\__loadF64($l19 + 704);
$l73 = $l75 + $t533;
$l73 = (($l73 <= (0.0))) ? $l73 : ((\ceil((($l73 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
if ((($l70 > $l73))) { goto B2125; }
if ((($l73 != $l73))) { goto B2125; }
if ((($l70 == $l73))) { goto B2135; }
$l70 = $l73;
goto B2125;
B2135:
$l70 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l73))[1]) & (\unpack('q', \pack('e', $l70))[1]))))[1];
B2125:
namespace\__storeF64($l2, $l70);
B2100:
$l67 = (namespace\__loadI64($l24));
$t538 = namespace\__loadI64((($l24 + 4294967288) & 0xFFFFFFFF));
if (((((($l67 < -6917529027641081856)) ? (((($l67 >> 56) & 255)) & 31) : $t538) === 0))) { goto B2075; }
F1545::run(($l19 + 696) & 0xFFFFFFFF, $l1, ($l24 + 4294967280) & 0xFFFFFFFF, $l58);
$l70 = (namespace\__loadF64($l18));
$t541 = namespace\__loadF64($l19 + 696);
$l73 = $l75 + $t541;
$l73 = (($l73 <= (0.0))) ? $l73 : ((\ceil((($l73 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
if ((($l70 > $l73))) { goto B2151; }
if ((($l73 != $l73))) { goto B2151; }
if ((($l70 == $l73))) { goto B2161; }
$l70 = $l73;
goto B2151;
B2161:
$l70 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l73))[1]) & (\unpack('q', \pack('e', $l70))[1]))))[1];
B2151:
namespace\__storeF64($l18, $l70);
if ((!(($l23 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B2052; }
$l73 = (namespace\__loadF64($l2));
$t547 = namespace\__loadF64($l19 + 704);
$l75 = $l75 + $t547;
$l75 = (($l75 <= (0.0))) ? $l75 : ((\ceil((($l75 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
if ((($l73 > $l75))) { goto B2172; }
if ((($l75 != $l75))) { goto B2172; }
if ((($l73 == $l75))) { goto B2182; }
$l73 = $l75;
goto B2172;
B2182:
$l73 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l75))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1];
B2172:
namespace\__storeF64($l2, $l73);
B2075:
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
$l53 = ($l53 + 48) & 0xFFFFFFFF;
$l56 = ($l56 + 4) & 0xFFFFFFFF;
$l57 = ($l57 + 8) & 0xFFFFFFFF;
$l18 = ($l18 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
B2055:
if (($l43)) { goto B2201; }
namespace\f85($l45);
namespace\f85($l44);
B2201:
$l23 = (\is_int($v64 = $l40 + $l42) ? $v64 : namespace\__add64($l40, $l42));
if (((($l23 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN)))) { goto B2051; }
$l40 = $l23;
continue 2;
B2054:
namespace\f48(928337649, 923);
namespace\__trap();
B2053:
namespace\f48(928337649, 965);
namespace\__trap();
B2052:
namespace\f48(928337649, 1002);
namespace\__trap();
B2051:
namespace\f45(928337649, 1014);
namespace\__trap();
B173:
$l48 = (\is_int($v64 = $l48 + -1) ? $v64 : namespace\__add64($l48, -1));
$l49 = (\is_int($v64 = $l49 + 1) ? $v64 : namespace\__add64($l49, 1));
$l23 = $l51;
continue 1;
}
B129:
break;
}
if ((($l20 === 0))) { goto B124; }
B125:
namespace\f85($l21);
B124:
$l61 = (namespace\__loadI64($l19 + 656));
if ((($l61 === 0))) { goto B2240; }
$l53 = (namespace\__loadI32($l19 + 648));
$l2 = $l53;
$l23 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l23 !== $l61))) { goto B2253; }
$l56 = (namespace\__loadI32($l0 + 736));
$l54 = (namespace\__loadI64($l0 + 2432));
$l22 = (namespace\__loadI32($l17));
$l50 = (namespace\__loadI64($l17 + 8));
$l35 = (namespace\__loadI64($l16 + 8));
$l57 = $l9 & 1;
$l60 = 0;
goto B2252;
B2253:
$l24 = ($l53 + (namespace\__mul32((($l23 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
namespace\__storeI64($l19 + 504, (namespace\__loadI64($l24 + 22)));
namespace\__storeI64($l19 + 512, (namespace\__loadI64($l24 + 30)));
namespace\__storeI64($l19 + 520, (namespace\__loadI64($l24 + 38)));
namespace\__storeI3216($l19 + 528, (namespace\__loadI3216U($l24 + 46)));
$l67 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
$l56 = (namespace\__loadI32($l24 + 16));
$l71 = (namespace\__loadI64($l24 + 8));
$l57 = ($l71 & 0xFFFFFFFF);
$l55 = (namespace\__loadI64($l24));
$l58 = ($l55 & 0xFFFFFFFF);
$l59 = (((($l71 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l62 = (((($l55 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l63 = (namespace\__loadI3216U($l24 + 20));
$l18 = $l63 & 65535;
$l24 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l23 === 0))) === 0))) { goto B2296; }
$l23 = 0;
goto B2251;
B2296:
if ((((namespace\__loadI3216U((($l24 + 20) & 0xFFFFFFFF))) <= $l18))) { goto B2251; }
namespace\__copy($__bloodpdfEngineM, ($l24 + 48) & 0xFFFFFFFF, $l24, 48);
$l23 = (\is_int($v64 = $l23 + -1) ? $v64 : namespace\__add64($l23, -1));
$l24 = ($l24 + 4294967248) & 0xFFFFFFFF;
continue 1;
}
B2252:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l60 === $l61))) { goto B2319; }
$l24 = 0;
$l18 = ((namespace\__loadI32($l19 + 648)) + (namespace\__mul32((($l60 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$l2 = (namespace\__loadI32($l18));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l54 ^ \PHP_INT_MIN)))) { goto B2323; }
$l24 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B2323:
if ((($l24 < $l56))) { goto B2318; }
namespace\f48(928337649, 1103);
namespace\__trap();
B2319:
$l4 = (namespace\__loadI32($l16));
$l66 = (namespace\__loadI64($l19 + 656));
$l65 = $l8 & 1;
$l74 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l74 === $l66))) { goto B2358; }
$l18 = 0;
$t584 = namespace\__loadI64($l0 + 2432);
$l24 = ((namespace\__loadI32($l19 + 648)) + (namespace\__mul32((($l74 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$l63 = (namespace\__loadI32($l24));
if ((!(($l63 ^ \PHP_INT_MIN) < ($t584 ^ \PHP_INT_MIN)))) { goto B2362; }
$l18 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l63 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B2362:
$t590 = namespace\__loadI64($l0 + 736);
if (((($l18 ^ \PHP_INT_MIN) < ($t590 ^ \PHP_INT_MIN)))) { goto B2357; }
namespace\f48(928337649, 1296);
namespace\__trap();
B2358:
if (((((int)(((namespace\__loadI64($l19 + 664)) === 0))) === 0))) { goto B2239; }
goto B2238;
B2357:
$t594 = namespace\__loadI6416U($l24 + 20);
$l53 = (namespace\__loadI32($l24 + 4));
$l67 = $l53;
$l23 = (\is_int($v64 = $t594 + $l67) ? $v64 : namespace\__add64($t594, $l67));
$l61 = ((($l23 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN))) ? $l23 : $l35;
$l23 = (namespace\__loadI64($l24 + 40));
$l52 = (namespace\__loadI64($l24 + 32));
$l58 = ((namespace\__loadI32($l0 + 728)) + ((($l18 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F143::run(($l19 + 472) & 0xFFFFFFFF, $l58, $l6);
$t599 = namespace\__loadF64($l58 + 2744);
$t600 = namespace\__loadI328U((($l58 + 2756) & 0xFFFFFFFF));
$t601 = F942::run($t599, $t600);
$t602 = namespace\__loadF64($l58 + 2712);
$t603 = namespace\__loadI328U((($l58 + 2724) & 0xFFFFFFFF));
$t604 = F942::run($t602, $t603);
$l70 = $t601 + $t604;
$l24 = 0;
$l11 = 0.0;
if (($l65)) { goto B2408; }
$l76 = 0.0;
$l75 = $l70;
goto B2407;
B2408:
$l76 = $l70 * (0.5);
if (((namespace\__loadI328U($l12)))) { goto B2416; }
$l75 = $l76;
goto B2407;
B2416:
$l23 = (\is_int($v64 = $l52 + $l23) ? $v64 : namespace\__add64($l52, $l23));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l52 ^ \PHP_INT_MIN)))) { goto B2423; }
namespace\f45(928337649, 1338);
namespace\__trap();
B2423:
$l71 = (namespace\__loadI64($l12 + 64));
$l54 = (\is_int($v64 = $l71 + 1) ? $v64 : namespace\__add64($l71, 1));
if ((($l54 === 0))) { goto B2345; }
$l55 = (namespace\__loadI64($l12 + 56));
$l23 = ((($l23 ^ \PHP_INT_MIN) < ($l55 ^ \PHP_INT_MIN))) ? $l23 : $l55;
$l60 = ((($l23 ^ \PHP_INT_MIN) < ($l52 ^ \PHP_INT_MIN))) ? $l52 : $l23;
$l73 = 0.0;
$l72 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l23 = $l52;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l60 === $l23))) { goto B2444; }
if (((($l71 ^ \PHP_INT_MIN) < ($l67 ^ \PHP_INT_MIN)))) { goto B2449; }
namespace\f20(($l19 + 112) & 0xFFFFFFFF, $l23, 0, $l54, 0);
if (((((int)(((namespace\__loadI64($l19 + 120)) === 0))) === 0))) { goto B2346; }
$l69 = (namespace\__loadI64($l19 + 112));
$l55 = (\is_int($v64 = $l69 + $l67) ? $v64 : namespace\__add64($l69, $l67));
if (((($l55 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN)))) { goto B2347; }
$t618 = namespace\__loadI64($l12 + 40);
if ((!(($l55 ^ \PHP_INT_MIN) < ($t618 ^ \PHP_INT_MIN)))) { goto B2348; }
$l75 = (F946::run(((namespace\__loadI32($l12 + 32)) + (namespace\__mul32((($l55 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF));
if ((($l73 > $l75))) { goto B2449; }
if ((($l75 != $l75))) { goto B2449; }
if ((($l73 == $l75))) { goto B2471; }
$l73 = $l75;
goto B2449;
B2471:
$l73 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l75))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1];
B2449:
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
if (((($l71 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
namespace\f20(($l19 + 96) & 0xFFFFFFFF, $l52, 0, $l54, 0);
if (((((int)(((namespace\__loadI64($l19 + 104)) === 0))) === 0))) { goto B2349; }
$l69 = (namespace\__loadI64($l19 + 96));
$l55 = (\is_int($v64 = $l69 + $l61) ? $v64 : namespace\__add64($l69, $l61));
if (((($l55 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN)))) { goto B2350; }
$t630 = namespace\__loadI64($l12 + 40);
if ((!(($l55 ^ \PHP_INT_MIN) < ($t630 ^ \PHP_INT_MIN)))) { goto B2351; }
$l52 = $l23;
$l75 = (F946::run(((namespace\__loadI32($l12 + 32)) + (namespace\__mul32((($l55 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF));
if ((($l72 > $l75))) { continue 1; }
$l52 = $l23;
if ((($l75 != $l75))) { continue 1; }
$l72 = (($l72 == $l75)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l75))[1]) & (\unpack('q', \pack('e', $l72))[1]))))[1]) : $l75;
$l52 = $l23;
continue 1;
B2444:
break;
}
$l75 = ($l72 + $l73) * (0.5);
$l24 = 1;
B2407:
$l73 = (namespace\__loadF64($l19 + 480));
$l72 = (namespace\__loadF64($l19 + 496));
if ((!namespace\__ltu64(((\is_int($v64 = $l67 + 1) ? $v64 : namespace\__add64($l67, 1))), $l61))) { goto B2518; }
$l23 = (\is_int($v64 = $l61 - $l67) ? $v64 : namespace\__sub64($l61, $l67));
$l71 = (\is_int($v64 = $l23 + -1) ? $v64 : namespace\__add64($l23, -1));
if (((($l23 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN)))) { goto B2352; }
$l11 = $l7 * (namespace\__u64tof($l71));
B2518:
$l74 = (\is_int($v64 = $l74 + 1) ? $v64 : namespace\__add64($l74, 1));
$l85 = $l75 + ($l72 + $l73);
if (((($l9 & 1) === 0))) { goto B2530; }
if ((((namespace\__loadI328U($l58 + 1464)) === 2))) { continue 1; }
namespace\f552(($l19 + 32) & 0xFFFFFFFF, ($l58 + 1448) & 0xFFFFFFFF, $l6);
if ((((namespace\__loadI64($l19 + 32)) !== 1))) { goto B2538; }
$l23 = (namespace\__loadI64($l19 + 40));
goto B2537;
B2538:
F1624::run(($l19 + 16) & 0xFFFFFFFF, $l27, $l63);
if ((((namespace\__loadI64($l19 + 16)) !== 0))) { continue 1; }
F1625::run($l19, $l27, $l63, 1247696);
if ((((namespace\__loadI64($l19)) !== 1))) { continue 1; }
$l23 = (namespace\__loadI64($l19 + 8));
B2537:
$l75 = \unpack('e', \pack('q', $l23))[1];
$l75 = (((namespace\__loadI328U($l58 + 3037))) ? $l75 : ($l85 + $l75)) - $l11;
if (((((int)(($l75 >= (0.0)))) === 0))) { goto B2558; }
if ((($l75 != (0.0)))) { goto B2557; }
B2558:
$l75 = 0.0;
B2557:
$l23 = (\is_int($v64 = $l61 - $l67) ? $v64 : namespace\__sub64($l61, $l67));
if (((($l61 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B2353; }
if ((($l23 === 0))) { continue 1; }
$l71 = ((($l67 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN))) ? $l61 : $l67;
$l75 = namespace\__fdiv($l75, (namespace\__u64tof($l23)));
$l2 = (namespace\__loadI32($l14));
$l53 = (namespace\__loadI32($l15));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l23 = (namespace\__loadI64($l14 + 8));
$l55 = ((($l23 ^ \PHP_INT_MIN) < ($l67 ^ \PHP_INT_MIN))) ? $l67 : $l23;
$l18 = ($l67 & 0xFFFFFFFF);
$l24 = ($l18 << (4 & 31)) & 0xFFFFFFFF;
$l60 = (namespace\__loadI64($l15 + 8));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l71 === $l67))) { continue 3; }
if ((($l55 === $l67))) { goto B2354; }
$l23 = (\is_int($v64 = $l67 + 1) ? $v64 : namespace\__add64($l67, 1));
if (((namespace\__loadI328U((($l2 + $l24) & 0xFFFFFFFF))))) { goto B2597; }
if ((!(($l67 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN)))) { goto B2529; }
if ((((namespace\__loadI328U((($l53 + $l24) & 0xFFFFFFFF))) === 0))) { goto B2596; }
B2597:
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l67 = $l23;
continue 1;
B2596:
break;
}
if ((((namespace\__loadI64($l15 + 16)) !== 0))) { goto B2614; }
namespace\__store24($l19 + 696, 0, $l60, $l53);
F948::run(($l19 + 696) & 0xFFFFFFFF, $l60, $l60, 1856675299);
$l53 = (namespace\__loadI32($l19 + 696));
$l67 = (namespace\__loadI64($l19 + 704));
namespace\__store24($l15, (namespace\__loadI64($l19 + 712)), $l67, $l53);
B2614:
$l24 = ($l53 + (($l18 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
namespace\__storeF64($l24 + 8, $l75);
namespace\__storeI64($l24, 1);
$l67 = $l23;
continue 1;
}
B2530:
F1629::run(($l19 + 696) & 0xFFFFFFFF, $l0, $l1, $l63, $l13, 1);
$t672 = namespace\__loadF64($l19 + 696);
$l75 = ($l24) ? ($l70 - $l75) : $l76;
$l83 = ($t672 - $l75) - $l11;
if (((((int)(($l83 >= (0.0)))) === 0))) { goto B2642; }
if ((($l83 != (0.0)))) { goto B2641; }
B2642:
$l83 = 0.0;
B2641:
$l10 = $l83;
$l75 = ((namespace\__loadF64($l19 + 704)) - $l75) - $l11;
if ((($l83 > $l75))) { goto B2654; }
$l10 = $l83;
if ((($l75 != $l75))) { goto B2654; }
if ((($l83 == $l75))) { goto B2662; }
$l10 = $l75;
goto B2654;
B2662:
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l75))[1]) & (\unpack('q', \pack('e', $l83))[1]))))[1];
B2654:
$l60 = ((($l67 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN))) ? $l50 : $l67;
$l8 = (int)((($l67 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN)));
$l71 = ($l8) ? $l61 : $l67;
$l68 = (namespace\__loadI64($l14 + 8));
$l55 = ((($l67 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN))) ? $l68 : $l67;
$l57 = (namespace\__loadI32($l15));
$l69 = (namespace\__loadI64($l15 + 8));
$l56 = (namespace\__loadI32($l14));
$l52 = 0;
$l82 = 0.0;
$l24 = ($l53 << (3 & 31)) & 0xFFFFFFFF;
$l59 = ($l4 + $l24) & 0xFFFFFFFF;
$l18 = $l59;
$l62 = ($l22 + $l24) & 0xFFFFFFFF;
$l2 = $l62;
$l64 = ($l53 << (4 & 31)) & 0xFFFFFFFF;
$l24 = $l64;
$l23 = $l67;
$l80 = 0.0;
$l54 = 0;
$l81 = 0.0;
$l76 = 0.0;
$l72 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l71 === $l23))) { goto B2718; }
if ((($l60 === $l23))) { goto B2717; }
if ((($l55 === $l23))) { goto B2716; }
$l73 = (namespace\__loadF64($l18));
$l70 = (namespace\__loadF64($l2));
$l53 = ($l56 + $l24) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l53)) !== 1))) { goto B2729; }
$t690 = namespace\__loadF64((($l53 + 8) & 0xFFFFFFFF));
$l75 = $l6 * (namespace\__fdiv($t690, (100.0)));
if ((($l73 > $l75))) { goto B2700; }
if ((($l75 != $l75))) { goto B2700; }
if ((($l73 != $l75))) { goto B2699; }
$l75 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l75))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1];
goto B2699;
B2729:
if (((($l23 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN)))) { goto B2745; }
namespace\f48(928337649, 1626);
namespace\__trap();
B2745:
$l53 = ($l57 + $l24) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l53)) === 1))) { goto B2701; }
$l80 = $l80 + $l70;
$l54 = (\is_int($v64 = $l54 + 1) ? $v64 : namespace\__add64($l54, 1));
$l75 = $l70;
goto B2699;
B2718:
if (((((int)(($l83 > $l72))) === 0))) { goto B2710; }
$l73 = $l83 - $l72;
if ((($l54 === 0))) { goto B2711; }
$l24 = ($l56 + $l64) & 0xFFFFFFFF;
$l18 = ($l57 + $l64) & 0xFFFFFFFF;
$l70 = namespace\__fdiv($l73, (namespace\__u64tof($l54)));
$l53 = $l62;
$l2 = $l59;
$l23 = $l67;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l71 === $l23))) { goto B2710; }
if ((($l55 === $l23))) { goto B2715; }
if (((namespace\__loadI328U($l24)))) { goto B2777; }
if ((!(($l23 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN)))) { goto B2714; }
if (((namespace\__loadI328U($l18)))) { goto B2777; }
$l75 = $l70;
if (((((int)(($l80 > (0.001)))) === 0))) { goto B2787; }
if ((!(($l23 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B2713; }
$t708 = namespace\__loadF64($l53);
$l75 = $l73 * (namespace\__fdiv($t708, $l80));
B2787:
if ((!(($l23 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B2712; }
$t710 = namespace\__loadF64($l2);
namespace\__storeF64($l2, $l75 + $t710);
B2777:
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 16) & 0xFFFFFFFF;
$l53 = ($l53 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
B2717:
namespace\f48(928337649, 1603);
namespace\__trap();
B2716:
namespace\f48(928337649, 1608);
namespace\__trap();
B2715:
namespace\f48(928337649, 1690);
namespace\__trap();
B2714:
namespace\f48(928337649, 1694);
namespace\__trap();
B2713:
namespace\f48(928337649, 1705);
namespace\__trap();
B2712:
namespace\f48(928337649, 1718);
namespace\__trap();
B2711:
if ((($l52 === 0))) { goto B2829; }
$l24 = ($l56 + $l64) & 0xFFFFFFFF;
$l18 = ($l57 + $l64) & 0xFFFFFFFF;
$l79 = namespace\__fdiv($l73, (namespace\__u64tof($l52)));
$l2 = $l59;
$l23 = $l67;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l71 === $l23))) { goto B2710; }
if ((($l55 === $l23))) { goto B2828; }
if (((namespace\__loadI328U($l24)))) { goto B2843; }
if ((!(($l23 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN)))) { goto B2827; }
if ((((namespace\__loadI328U($l18)) !== 1))) { goto B2843; }
$l75 = (namespace\__loadF64($l2));
$l70 = $l79;
if (((((int)(($l82 > (0.001)))) === 0))) { goto B2855; }
$l72 = $l75;
$l70 = (namespace\__loadF64((($l18 + 8) & 0xFFFFFFFF)));
if ((($l75 > $l70))) { goto B2859; }
$l72 = $l75;
if ((($l70 != $l70))) { goto B2859; }
if ((($l75 == $l70))) { goto B2867; }
$l72 = $l70;
goto B2859;
B2867:
$l72 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l70))[1]) & (\unpack('q', \pack('e', $l75))[1]))))[1];
B2859:
$l70 = $l73 * (namespace\__fdiv($l72, $l82));
B2855:
namespace\__storeF64($l2, $l70 + $l75);
B2843:
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 16) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
B2829:
if (($l8)) { goto B2826; }
goto B2709;
B2828:
namespace\f48(928337649, 1732);
namespace\__trap();
B2827:
namespace\f48(928337649, 1737);
namespace\__trap();
B2826:
$l23 = (\is_int($v64 = $l61 - $l67) ? $v64 : namespace\__sub64($l61, $l67));
$l75 = namespace\__fdiv($l73, (namespace\__u64tof($l23)));
$l24 = $l59;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l23 === 0))) { goto B2710; }
$t727 = namespace\__loadF64($l24);
namespace\__storeF64($l24, $l75 + $t727);
$l23 = (\is_int($v64 = $l23 + -1) ? $v64 : namespace\__add64($l23, -1));
$l24 = ($l24 + 8) & 0xFFFFFFFF;
continue 1;
}
B2710:
if (((((int)(($l10 > $l76))) === 0))) { goto B2709; }
$l73 = $l10 - $l76;
if ((($l54 === 0))) { goto B2913; }
$l24 = ($l56 + $l64) & 0xFFFFFFFF;
$l18 = ($l57 + $l64) & 0xFFFFFFFF;
$l70 = namespace\__fdiv($l73, (namespace\__u64tof($l54)));
$l2 = $l62;
$l23 = $l67;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l71 === $l23))) { goto B2709; }
if ((($l55 === $l23))) { goto B2702; }
if (((namespace\__loadI328U($l24)))) { goto B2927; }
if ((!(($l23 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN)))) { goto B2703; }
if (((namespace\__loadI328U($l18)))) { goto B2927; }
$l75 = $l70;
if (((((int)(($l80 > (0.001)))) === 0))) { goto B2937; }
if ((!(($l23 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B2704; }
$t739 = namespace\__loadF64($l2);
$l75 = $l73 * (namespace\__fdiv($t739, $l80));
B2937:
if ((!(($l23 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B2705; }
$t741 = namespace\__loadF64($l2);
namespace\__storeF64($l2, $l75 + $t741);
B2927:
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 16) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
B2913:
if ((($l52 === 0))) { goto B2709; }
$l24 = ($l56 + $l64) & 0xFFFFFFFF;
$l18 = ($l57 + $l64) & 0xFFFFFFFF;
$l72 = namespace\__fdiv($l73, (namespace\__u64tof($l52)));
$l2 = $l62;
$l23 = $l67;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l71 === $l23))) { goto B2709; }
if ((($l55 === $l23))) { goto B2706; }
if (((namespace\__loadI328U($l24)))) { goto B2970; }
if ((!(($l23 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN)))) { goto B2707; }
if ((((namespace\__loadI328U($l18)) !== 1))) { goto B2970; }
$l75 = $l72;
if (((((int)(($l82 > (0.001)))) === 0))) { goto B2980; }
$l70 = (namespace\__loadF64($l59));
$l75 = (namespace\__loadF64((($l18 + 8) & 0xFFFFFFFF)));
if ((($l70 > $l75))) { goto B2983; }
if ((($l75 != $l75))) { goto B2983; }
if ((($l70 == $l75))) { goto B2992; }
$l70 = $l75;
goto B2983;
B2992:
$l70 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l75))[1]) & (\unpack('q', \pack('e', $l70))[1]))))[1];
B2983:
$l75 = $l73 * (namespace\__fdiv($l70, $l82));
B2980:
if ((!(($l23 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B2708; }
$t757 = namespace\__loadF64($l2);
namespace\__storeF64($l2, $l75 + $t757);
B2970:
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 16) & 0xFFFFFFFF;
$l59 = ($l59 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
B2709:
if ((((namespace\__loadI328U($l58 + 1464)) === 2))) { continue 2; }
namespace\f552(($l19 + 80) & 0xFFFFFFFF, ($l58 + 1448) & 0xFFFFFFFF, $l6);
if ((((namespace\__loadI64($l19 + 80)) !== 1))) { goto B3020; }
$l23 = (namespace\__loadI64($l19 + 88));
goto B3019;
B3020:
F1624::run(($l19 + 64) & 0xFFFFFFFF, $l27, $l63);
if ((((namespace\__loadI64($l19 + 64)) !== 0))) { continue 2; }
F1625::run(($l19 + 48) & 0xFFFFFFFF, $l27, $l63, 1247696);
if ((((namespace\__loadI64($l19 + 48)) !== 1))) { continue 2; }
$l23 = (namespace\__loadI64($l19 + 56));
B3019:
$l75 = \unpack('e', \pack('q', $l23))[1];
$l75 = (((namespace\__loadI328U($l58 + 3037))) ? $l75 : ($l85 + $l75)) - $l11;
if (((((int)(($l75 >= (0.0)))) === 0))) { goto B3040; }
if ((($l75 != (0.0)))) { goto B3039; }
B3040:
$l75 = 0.0;
B3039:
if (((((int)(($l75 > ($l81 + (0.001))))) === 0))) { continue 2; }
$l70 = $l75 - $l81;
if ((($l54 === 0))) { goto B3058; }
$l24 = ($l56 + $l64) & 0xFFFFFFFF;
$l18 = ($l57 + $l64) & 0xFFFFFFFF;
$l73 = namespace\__fdiv($l70, (namespace\__u64tof($l54)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l71 === $l67))) { continue 3; }
if ((($l55 === $l67))) { goto B3054; }
if (((namespace\__loadI328U($l24)))) { goto B3070; }
if ((!(($l67 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN)))) { goto B3055; }
if (((namespace\__loadI328U($l18)))) { goto B3070; }
$l75 = $l73;
if (((((int)(($l80 > (0.001)))) === 0))) { goto B3080; }
if ((!(($l67 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B3056; }
$t782 = namespace\__loadF64($l62);
$l75 = $l70 * (namespace\__fdiv($t782, $l80));
B3080:
if ((!(($l67 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B3057; }
$t784 = namespace\__loadF64($l62);
namespace\__storeF64($l62, $l75 + $t784);
B3070:
$l67 = (\is_int($v64 = $l67 + 1) ? $v64 : namespace\__add64($l67, 1));
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 16) & 0xFFFFFFFF;
$l62 = ($l62 + 8) & 0xFFFFFFFF;
continue 1;
}
B3058:
if ((($l52 === 0))) { continue 2; }
$l73 = namespace\__fdiv($l70, (namespace\__u64tof($l52)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l55 = ((($l68 ^ \PHP_INT_MIN) < ($l67 ^ \PHP_INT_MIN))) ? $l67 : $l68;
$l18 = ($l67 & 0xFFFFFFFF);
$l24 = ($l18 << (4 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l71 === $l67))) { continue 4; }
if ((($l55 === $l67))) { goto B3111; }
$l23 = (\is_int($v64 = $l67 + 1) ? $v64 : namespace\__add64($l67, 1));
if (((namespace\__loadI328U((($l56 + $l24) & 0xFFFFFFFF))))) { goto B3121; }
if ((!(($l67 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN)))) { goto B3120; }
$l2 = ($l57 + $l24) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l2)) === 1))) { goto B3112; }
B3121:
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l67 = $l23;
continue 1;
B3120:
break;
}
namespace\f48(928337649, 2025);
namespace\__trap();
B3112:
$l75 = (namespace\__loadF64($l2 + 8));
$l72 = $l73;
if (((((int)(($l82 > (0.001)))) === 0))) { goto B3108; }
$l72 = (namespace\__loadF64((($l4 + (($l18 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l72 > $l75))) { goto B3110; }
if ((($l75 != $l75))) { goto B3110; }
$l76 = $l75;
if ((($l72 != $l75))) { goto B3109; }
$l76 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l75))[1]) & (\unpack('q', \pack('e', $l72))[1]))))[1];
goto B3109;
B3111:
namespace\f48(928337649, 2020);
namespace\__trap();
B3110:
$l76 = $l72;
B3109:
$l72 = $l70 * (namespace\__fdiv($l76, $l82));
B3108:
$l75 = $l75 + $l72;
if ((((namespace\__loadI64($l15 + 16)) !== 0))) { goto B3167; }
namespace\__store24($l19 + 696, 0, $l69, $l57);
F948::run(($l19 + 696) & 0xFFFFFFFF, $l69, $l69, 1856675299);
$l57 = (namespace\__loadI32($l19 + 696));
$l67 = (namespace\__loadI64($l19 + 704));
namespace\__store24($l15, (namespace\__loadI64($l19 + 712)), $l67, $l57);
B3167:
$l24 = ($l57 + (($l18 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
namespace\__storeF64($l24 + 8, $l75);
namespace\__storeI64($l24, 1);
$l69 = (namespace\__loadI64($l15 + 8));
$l68 = (namespace\__loadI64($l14 + 8));
$l67 = $l23;
continue 1;
}
B3057:
namespace\f48(928337649, 2006);
namespace\__trap();
B3056:
namespace\f48(928337649, 1993);
namespace\__trap();
B3055:
namespace\f48(928337649, 1982);
namespace\__trap();
B3054:
namespace\f48(928337649, 1978);
namespace\__trap();
B2708:
namespace\f48(928337649, 1889);
namespace\__trap();
B2707:
namespace\f48(928337649, 1861);
namespace\__trap();
B2706:
namespace\f48(928337649, 1856);
namespace\__trap();
B2705:
namespace\f48(928337649, 1842);
namespace\__trap();
B2704:
namespace\f48(928337649, 1829);
namespace\__trap();
B2703:
namespace\f48(928337649, 1818);
namespace\__trap();
B2702:
namespace\f48(928337649, 1814);
namespace\__trap();
B2701:
$l75 = $l73;
$l79 = (namespace\__loadF64((($l53 + 8) & 0xFFFFFFFF)));
if ((($l73 > $l79))) { goto B3231; }
$l75 = $l73;
if ((($l79 != $l79))) { goto B3231; }
if ((($l73 == $l79))) { goto B3239; }
$l75 = $l79;
goto B3231;
B3239:
$l75 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l79))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1];
B3231:
$l52 = (\is_int($v64 = $l52 + 1) ? $v64 : namespace\__add64($l52, 1));
$l82 = $l82 + $l75;
goto B2699;
B2700:
$l75 = $l73;
B2699:
$l72 = $l72 + $l73;
$l76 = $l76 + $l70;
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
$l18 = ($l18 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l81 = $l81 + $l75;
continue 1;
}
B2529:
break;
}
namespace\f48(928337649, 1532);
namespace\__trap();
B2354:
namespace\f48(928337649, 1528);
namespace\__trap();
B2353:
namespace\f45(928337649, 1511);
namespace\__trap();
B2352:
namespace\f45(928337649, 1439);
namespace\__trap();
B2351:
namespace\f48(928337649, 1383);
namespace\__trap();
B2350:
namespace\f45(928337649, 1387);
namespace\__trap();
B2349:
namespace\f45(928337649, 1388);
namespace\__trap();
B2348:
namespace\f48(928337649, 1365);
namespace\__trap();
B2347:
namespace\f45(928337649, 1369);
namespace\__trap();
B2346:
namespace\f45(928337649, 1370);
namespace\__trap();
B2345:
namespace\f45(928337649, 1345);
namespace\__trap();
B2318:
$t810 = namespace\__loadI6416U($l18 + 20);
$l23 = (namespace\__loadI6432U($l18 + 4));
$l67 = (\is_int($v64 = $t810 + $l23) ? $v64 : namespace\__add64($t810, $l23));
$l67 = ((($l67 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN))) ? $l67 : $l35;
$l60 = (\is_int($v64 = $l60 + 1) ? $v64 : namespace\__add64($l60, 1));
$l24 = ((namespace\__loadI32($l0 + 728)) + ((($l24 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t814 = (namespace\__loadI328U((($l24 + 1464) & 0xFFFFFFFF)));
if ($t814 === 0) { goto B3305; } elseif ($t814 === 1) { continue 1; } elseif ($t814 === 2) { goto B3306; } else { continue 1; }
B3306:
$l73 = (namespace\__loadF64((($l24 + 1456) & 0xFFFFFFFF)));
if ((($l73 > (0.0)))) { goto B3304; }
continue 1;
B3305:
F1624::run(($l19 + 128) & 0xFFFFFFFF, $l27, $l2);
if ((((namespace\__loadI64($l19 + 128)) !== 1))) { continue 1; }
$l73 = (namespace\__loadF64($l19 + 136));
B3304:
if (($l57)) { goto B3328; }
$l71 = ((($l23 ^ \PHP_INT_MIN) < ($l67 ^ \PHP_INT_MIN))) ? $l67 : $l23;
$l69 = (namespace\__loadI64($l14 + 8));
$l55 = ((($l23 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN))) ? $l69 : $l23;
$l53 = (namespace\__loadI32($l14));
$l52 = 0;
$l70 = 0.0;
$l67 = $l23;
$l75 = 0.0;
goto B3327;
B3328:
$l55 = (\is_int($v64 = $l67 - $l23) ? $v64 : namespace\__sub64($l67, $l23));
if (((($l67 ^ \PHP_INT_MIN) < ($l55 ^ \PHP_INT_MIN)))) { goto B3326; }
if ((($l55 === 0))) { continue 1; }
$l71 = ((($l23 ^ \PHP_INT_MIN) < ($l67 ^ \PHP_INT_MIN))) ? $l67 : $l23;
$l75 = namespace\__fdiv($l73, (namespace\__u64tof($l55)));
$l53 = (namespace\__loadI32($l15));
$l2 = (namespace\__loadI32($l14));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l52 = (namespace\__loadI64($l14 + 8));
$l55 = ((($l52 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN))) ? $l23 : $l52;
$l18 = ($l23 & 0xFFFFFFFF);
$l24 = ($l18 << (4 & 31)) & 0xFFFFFFFF;
$l69 = (namespace\__loadI64($l15 + 8));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l71 === $l23))) { continue 3; }
if ((($l55 === $l23))) { goto B2315; }
$l67 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
if (((namespace\__loadI328U((($l2 + $l24) & 0xFFFFFFFF))))) { goto B3371; }
if ((!(($l23 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN)))) { goto B2314; }
if ((((namespace\__loadI328U((($l53 + $l24) & 0xFFFFFFFF))) === 0))) { goto B3370; }
B3371:
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l23 = $l67;
continue 1;
B3370:
break;
}
if ((((namespace\__loadI64($l14 + 16)) !== 0))) { goto B3388; }
namespace\__store24($l19 + 696, 0, $l52, $l2);
F948::run(($l19 + 696) & 0xFFFFFFFF, $l52, $l52, 1856675299);
$l2 = (namespace\__loadI32($l19 + 696));
$l23 = (namespace\__loadI64($l19 + 704));
namespace\__store24($l14, (namespace\__loadI64($l19 + 712)), $l23, $l2);
B3388:
$l24 = ($l2 + (($l18 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
namespace\__storeF64($l24 + 8, $l75);
namespace\__storeI64($l24, 1);
$l23 = $l67;
continue 1;
}
B3327:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l18 = ($l67 & 0xFFFFFFFF);
$l24 = ($l53 + (($l18 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l71 === $l67))) { goto B3414; }
if ((($l55 === $l67))) { goto B2313; }
if ((((namespace\__loadI328U($l24)) !== 1))) { goto B3425; }
$l67 = (\is_int($v64 = $l67 + 1) ? $v64 : namespace\__add64($l67, 1));
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$t845 = namespace\__loadF64((($l24 + 8) & 0xFFFFFFFF));
$l75 = $l75 + $t845;
$l24 = ($l24 + 16) & 0xFFFFFFFF;
continue 1;
B3425:
break;
}
if ((!(($l67 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B3438; }
$l67 = (\is_int($v64 = $l67 + 1) ? $v64 : namespace\__add64($l67, 1));
$l52 = (\is_int($v64 = $l52 + 1) ? $v64 : namespace\__add64($l52, 1));
$t847 = namespace\__loadF64((($l22 + (($l18 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l70 = $l70 + $t847;
continue 1;
B3438:
break;
}
namespace\f48(928337649, 1207);
namespace\__trap();
B3414:
if (((((int)(($l73 > ($l75 + (0.001))))) === 0))) { continue 1; }
if ((($l52 === 0))) { continue 1; }
$l72 = $l73 - $l75;
$l73 = namespace\__fdiv($l72, (namespace\__u64tof($l52)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l55 = ((($l69 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN))) ? $l23 : $l69;
$l24 = ($l23 & 0xFFFFFFFF);
$l18 = ($l24 + 4294967295) & 0xFFFFFFFF;
$l24 = ($l53 + (($l24 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l67 = $l23;
if ((($l71 === $l67))) { continue 3; }
if ((($l55 === $l67))) { goto B2312; }
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l23 = (\is_int($v64 = $l67 + 1) ? $v64 : namespace\__add64($l67, 1));
$l2 = (namespace\__loadI328U($l24));
$l24 = ($l24 + 16) & 0xFFFFFFFF;
if (($l2)) { continue 1; }
break;
}
$l75 = $l73;
if (((((int)(($l70 > (0.001)))) === 0))) { goto B3481; }
if ((!(($l67 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN)))) { goto B2311; }
$t856 = namespace\__loadF64((($l22 + (($l18 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l75 = $l72 * (namespace\__fdiv($t856, $l70));
B3481:
if ((((namespace\__loadI64($l14 + 16)) !== 0))) { goto B3489; }
namespace\__store24($l19 + 696, 0, $l69, $l53);
F948::run(($l19 + 696) & 0xFFFFFFFF, $l69, $l69, 1856675299);
$l53 = (namespace\__loadI32($l19 + 696));
$l67 = (namespace\__loadI64($l19 + 704));
namespace\__store24($l14, (namespace\__loadI64($l19 + 712)), $l67, $l53);
B3489:
$l24 = ($l53 + (($l18 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
namespace\__storeF64($l24 + 8, $l75);
namespace\__storeI64($l24, 1);
$l69 = (namespace\__loadI64($l14 + 8));
continue 1;
}
B3326:
break;
}
namespace\f45(928337649, 1144);
namespace\__trap();
B2315:
namespace\f48(928337649, 1161);
namespace\__trap();
B2314:
namespace\f48(928337649, 1165);
namespace\__trap();
B2313:
namespace\f48(928337649, 1189);
namespace\__trap();
B2312:
namespace\f48(928337649, 1229);
namespace\__trap();
B2311:
namespace\f48(928337649, 1240);
namespace\__trap();
B2251:
$l24 = ($l53 + (namespace\__mul32((($l23 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
namespace\__storeI3216($l24 + 20, $l63);
namespace\__storeI64($l24 + 22, (namespace\__loadI64($l19 + 504)));
namespace\__storeI64($l24 + 30, (namespace\__loadI64($l19 + 512)));
namespace\__storeI64($l24 + 38, (namespace\__loadI64($l19 + 520)));
namespace\__storeI3216($l24 + 46, (namespace\__loadI3216U($l19 + 528)));
namespace\__storeI32($l24 + 16, $l56);
namespace\__storeI64($l24, $l58 | ($l62 << (32 & 63)));
namespace\__storeI64($l24 + 8, $l57 | ($l59 << (32 & 63)));
$l2 = ($l2 + 48) & 0xFFFFFFFF;
$l23 = $l67;
continue 1;
}
B2240:
if ((((namespace\__loadI64($l19 + 664)) === 0))) { goto B2238; }
B2239:
namespace\f85((namespace\__loadI6432U($l19 + 648)));
B2238:
$__bloodpdfEngineG0 = ($l19 + 4016) & 0xFFFFFFFF;
}
}
