<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F946 {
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
$l70 = 0;
$l71 = 0.0;
$l72 = 0;
$l73 = 0.0;
$l74 = 0.0;
$l75 = 0;
$l76 = 0.0;
$l77 = 0.0;
$l78 = 0;
$l79 = 0;
$l80 = 0.0;
$l81 = 0.0;
$l82 = 0.0;
$l83 = 0.0;
$l84 = 0.0;
$l85 = 0;
$l86 = 0.0;
$l87 = 0.0;
$l19 = ($__bloodpdfEngineG0 - 4016) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l19;
$l20 = 0;
$l21 = 0;
$l22 = $l9 & 1;
if (($l22)) { goto B72; }
$l20 = 0;
$l21 = 0;
$l23 = (namespace\__loadI64($l0 + 264));
if ((($l23 === 0))) { goto B72; }
$l20 = ((($l23 ^ \PHP_INT_MIN) < (2048 ^ \PHP_INT_MIN))) ? $l23 : 2048;
$l21 = ((F292::run($l20, 24, 1856675299)) & 0xFFFFFFFF);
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
B72:
namespace\__zero24($l19 + 648);
$l25 = ($l2 + 8) & 0xFFFFFFFF;
$l26 = ($l0 + 1472) & 0xFFFFFFFF;
$l27 = ($l13 + 1) & 0xFFFFFFFF;
$l28 = (int)(($l27 === 0));
$l29 = ((($l19 + 608) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l30 = (namespace\__loadI32($l17));
$l31 = (namespace\__loadI64($l17 + 8));
$l32 = (namespace\__loadI32($l16));
$l33 = ((($l19 + 536) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l34 = (namespace\__loadI32($l18));
$l35 = (namespace\__loadI64($l18 + 8));
$l36 = (namespace\__loadI64($l16 + 8));
$l37 = ($l0 + 3376) & 0xFFFFFFFF;
$l38 = ($l0 + 576) & 0xFFFFFFFF;
$l39 = ($l0 + 704) & 0xFFFFFFFF;
$l40 = 0;
$l41 = 0;
$l42 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l18 = ($l25 + (namespace\__mul32((($l40 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l24 = $l18;
if ((($l3 === $l40))) { goto B131; }
$l18 = ($l24 + 40) & 0xFFFFFFFF;
$l40 = (\is_int($v64 = $l40 + 1) ? $v64 : namespace\__add64($l40, 1));
$l43 = (namespace\__loadI64($l24));
if ((($l43 === 0))) { continue 1; }
break;
}
if ((((($l9 & $l42) & 1) === 0))) { goto B145; }
if (((((int)(($l20 === 0))) === 0))) { goto B127; }
goto B126;
B145:
$l44 = (int)(($l36 === 0));
if ((($l44 === 0))) { goto B153; }
$l45 = 0;
$l46 = 0;
goto B152;
B153:
$l45 = ((namespace\f267($l36, 4, 1856675299)) & 0xFFFFFFFF);
$l46 = ((namespace\f267($l36, 8, 1856675299)) & 0xFFFFFFFF);
B152:
$l47 = ($l22) ? 1 : $l43;
$l42 = $l9 | $l42;
$l48 = (namespace\__loadI32((($l24 + 4294967288) & 0xFFFFFFFF)));
$l23 = 0;
$l49 = $l43;
$l50 = $l41;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l23 === $l47))) { goto B176; }
if ((($l43 === $l23))) { goto B180; }
$l51 = (\is_int($v64 = $l41 + $l23) ? $v64 : namespace\__add64($l41, $l23));
if (((($l51 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN)))) { goto B183; }
$l52 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
$l53 = (\is_int($v64 = $l43 - $l23) ? $v64 : namespace\__sub64($l43, $l23));
$l54 = ($l48 + (((($l23 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l54 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l55 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l56 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l23 = $l56;
if ((($l23 === $l55))) { goto B175; }
$l56 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
if (($addr = $l54) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l24 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (namespace\__mul32((($l23 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
if (($addr = $l24 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l2 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l23 = $l2;
if ((!(($l23 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { continue 1; }
if (($addr = $l24 + 25) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l57 = (\ord($__bloodpdfEngineM[$addr]));
if (($addr = $l24 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l58 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l24 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l59 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l24) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l18 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l24 + 22) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$l60 = (\unpack('v', $__bloodpdfEngineM, $addr)[1]);
$l61 = $l60 & 65535;
$l62 = ((($l53 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN))) ? $l53 : $l61;
if (($addr = $l24 + 20) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$l63 = (\unpack('v', $__bloodpdfEngineM, $addr)[1]);
if (((($l63 & 65535) === 1))) { goto B233; }
$l64 = (namespace\__loadI3216U($l24 + 26));
$l65 = (namespace\__loadI328U($l24 + 24));
$l66 = (namespace\__loadI32($l24 + 8));
$l24 = (namespace\f74(($l19 + 648) & 0xFFFFFFFF, 48, 1856675299));
namespace\__storeI64($l24 + 40, $l62);
namespace\__storeI64($l24 + 32, $l51);
namespace\__storeI3216($l24 + 26, $l64);
namespace\__storeI328($l24 + 25, $l57);
namespace\__storeI328($l24 + 24, $l65);
namespace\__storeI3216($l24 + 22, $l60);
namespace\__storeI3216($l24 + 20, $l63);
namespace\__storeI32($l24 + 16, $l58);
namespace\__storeI32($l24 + 12, $l59);
namespace\__storeI32($l24 + 8, $l66);
namespace\__storeI32($l24 + 4, $l2);
namespace\__storeI32($l24, $l18);
continue 1;
B233:
if (((($l57 & 1) === 0))) { goto B263; }
if (($l22)) { continue 1; }
if ((($l58 === 0))) { goto B262; }
$l67 = $l59;
if ((!(($l67 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B271; }
$l68 = (\is_int($v64 = $l58 + $l67) ? $v64 : namespace\__add64($l58, $l67));
$l69 = ((($l68 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l68 : $l5;
$l70 = ((($l67 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN))) ? $l69 : $l67;
$l71 = 0.0;
$l72 = $l67;
$l73 = 0.0;
$l74 = 0.0;
goto B270;
B271:
namespace\__fill($__bloodpdfEngineM, ($l19 + 608) & 0xFFFFFFFF, 0, 40);
goto B261;
B270:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l18 = ($l4 + (((($l72 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l68 = $l72;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l70 === $l68))) { goto B298; }
$l72 = (\is_int($v64 = $l68 + 1) ? $v64 : namespace\__add64($l68, 1));
$l24 = (namespace\__loadI32($l18));
if (((($l24 >= 0x80000000 ? $l24 - 0x100000000 : $l24) >= namespace\__s32(4294967295)))) { goto B307; }
$l57 = $l24 & 1073741823;
F938::run(($l19 + 200) & 0xFFFFFFFF, $l0, $l57, (int)((($l24 & 1073741824) === 0)));
$l75 = (namespace\__loadI64($l19 + 200));
if (((($l75 & 255) !== 1))) { goto B306; }
$l68 = (($l75 >> 32) & 4294967295);
$t48 = namespace\__loadI64($l0 + 264);
if (((($l68 ^ \PHP_INT_MIN) < ($t48 ^ \PHP_INT_MIN)))) { goto B318; }
namespace\f48(49552460, 55);
namespace\__trap();
B318:
$l24 = ((namespace\__loadI32($l0 + 256)) + (namespace\__mul32((($l68 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF;
$t51 = namespace\__loadI32($l24 + 2144);
$l68 = (namespace\__loadI64($l24 + 2152));
F879::run(($l19 + 176) & 0xFFFFFFFF, $l0, $l24, (($l68 === 0)) ? 1298688 : $t51, $l68, $l57);
namespace\__storeI64($l19 + 3960, (namespace\__loadI64($l19 + 192)));
namespace\__storeI64($l19 + 3952, (namespace\__loadI64($l19 + 184)));
namespace\__storeI64($l19 + 3944, (namespace\__loadI64($l19 + 176)));
F1618::run(($l19 + 3904) & 0xFFFFFFFF, $l1, $l24, ($l19 + 3944) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l19 + 3960)) < 1))) { goto B339; }
namespace\f64(($l19 + 3944) & 0xFFFFFFFF);
B339:
$l76 = (namespace\__loadF64($l19 + 3904));
if ((($l74 > $l76))) { goto B345; }
if ((($l76 != $l76))) { goto B345; }
if ((($l74 == $l76))) { goto B352; }
$l74 = $l76;
goto B345;
B352:
$l74 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l76))[1]) & (\unpack('q', \pack('e', $l74))[1]))))[1];
B345:
$l76 = (namespace\__loadF64($l19 + 3912));
$l77 = $l71 + $l76;
$l24 = (F1202::run((namespace\__loadI328U($l24 + 3035)))) & 1;
$l71 = ($l24) ? $l77 : (0.0);
$l76 = ($l24) ? $l77 : $l76;
goto B291;
B307:
$t65 = namespace\__loadI64($l0 + 1624);
$l75 = $l24;
if ((!(($l75 ^ \PHP_INT_MIN) < ($t65 ^ \PHP_INT_MIN)))) { goto B297; }
$t69 = ((namespace\__loadI328U((((((namespace\__loadI32($l0 + 1616)) + ((($l24 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF))) + 4294967295) & 0xFFFFFFFF;
if ($t69 === 0) { goto B299; } elseif ($t69 === 1) { goto B305; } else { goto B306; }
B306:
$l68 = (\is_int($v64 = $l68 + 1) ? $v64 : namespace\__add64($l68, 1));
$l18 = ($l18 + 4) & 0xFFFFFFFF;
continue 1;
B305:
break;
}
F482::run(($l19 + 264) & 0xFFFFFFFF, $l26, $l24);
$l75 = (namespace\__loadI64($l19 + 264));
if (((($l75 & 255) === 1))) { goto B293; }
if ((((namespace\__loadI64($l0 + 264)) === 0))) { goto B296; }
$l18 = (namespace\__loadI32($l0 + 256));
goto B292;
B299:
$l18 = 0;
$t75 = namespace\__loadI64($l0 + 1424);
if ((!(($l75 ^ \PHP_INT_MIN) < ($t75 ^ \PHP_INT_MIN)))) { goto B398; }
$l18 = (namespace\__loadI32((((namespace\__loadI32($l0 + 1416)) + (($l24 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B398:
$t79 = namespace\__loadI64($l0 + 264);
if ((!(($l18 ^ \PHP_INT_MIN) < ($t79 ^ \PHP_INT_MIN)))) { goto B295; }
$l57 = (namespace\__loadI32($l0 + 256));
F873::run(($l19 + 280) & 0xFFFFFFFF, $l26, $l24);
$l68 = (namespace\__loadI64($l19 + 296));
namespace\__storeI64($l19 + 3984, $l68);
$l75 = (namespace\__loadI64($l19 + 288));
namespace\__storeI64($l19 + 3976, $l75);
namespace\__storeI32($l19 + 3972, (namespace\__loadI32($l19 + 284)));
$l58 = (namespace\__loadI32($l19 + 280));
namespace\__storeI32($l19 + 3968, $l58);
$l57 = ((($l57 + ((($l18 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF;
if (((((F1202::run((namespace\__loadI328U($l57)))) & 1) === 0))) { goto B427; }
if ((($l68 >= 1))) { goto B426; }
goto B424;
B427:
$l18 = (int)(($l68 < -6917529027641081856));
$l75 = namespace\__add64((($l18) ? (((($l68 >> 56) & 255)) & 31) : $l75), -2);
if ((((1 ^ \PHP_INT_MIN) < ($l75 ^ \PHP_INT_MIN)))) { goto B425; }
$t91 = ($l75 & 0xFFFFFFFF);
if ($t91 === 0) { goto B442; } elseif ($t91 === 1) { goto B441; } else { goto B442; }
B442:
if ((((namespace\__loadI3216U((($l18) ? (($l19 + 3968) & 0xFFFFFFFF) : $l58))) !== 29282))) { goto B425; }
if ((($l68 >= 1))) { goto B426; }
goto B424;
B441:
if (((namespace\f21(($l18) ? (($l19 + 3968) & 0xFFFFFFFF) : $l58, 1053963, 3)))) { goto B425; }
if ((($l68 < 1))) { goto B424; }
B426:
namespace\f64(($l19 + 3968) & 0xFFFFFFFF);
goto B424;
B425:
$l58 = (F1228::run(($l19 + 3968) & 0xFFFFFFFF));
if ((($l68 < 1))) { goto B464; }
namespace\f64(($l19 + 3968) & 0xFFFFFFFF);
B464:
$l18 = 0;
if (((($l58 & 1) === 0))) { goto B423; }
B424:
$l18 = (int)(((namespace\__loadI328U($l57)) !== 0));
B423:
if (($l28)) { goto B294; }
F942::run(($l19 + 3824) & 0xFFFFFFFF, $l0, $l1, $l24, $l27);
$l76 = (namespace\__loadF64($l19 + 3824));
if ((($l74 > $l76))) { goto B479; }
if ((($l76 != $l76))) { goto B479; }
if ((($l74 == $l76))) { goto B486; }
$l74 = $l76;
goto B479;
B486:
$l74 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l76))[1]) & (\unpack('q', \pack('e', $l74))[1]))))[1];
B479:
$l76 = (namespace\__loadF64($l19 + 3832));
$l77 = $l71 + $l76;
$l71 = ($l18) ? $l77 : (0.0);
$l76 = ($l18) ? $l77 : $l76;
goto B291;
B298:
$l76 = $l74;
if ((($l74 > $l73))) { goto B502; }
$l76 = $l74;
if ((($l73 != $l73))) { goto B502; }
if ((($l74 == $l73))) { goto B508; }
$l76 = $l73;
goto B502;
B508:
$l76 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l73))[1]) & (\unpack('q', \pack('e', $l74))[1]))))[1];
B502:
namespace\__storeI64($l29, 0);
namespace\__storeI64($l29 + 8, 0);
namespace\__storeI328($l29 + 16, 0);
namespace\__storeF64($l19 + 616, $l76);
namespace\__storeF64($l19 + 608, $l74);
goto B261;
B297:
namespace\f48(49552460, 109);
namespace\__trap();
B296:
namespace\f48(49552460, 137);
namespace\__trap();
B295:
namespace\f48(49552460, 187);
namespace\__trap();
B294:
namespace\f45(49552460, 227);
namespace\__trap();
B293:
$l18 = 0;
$t111 = namespace\__loadI64($l0 + 1424);
$l75 = (($l75 >> 32) & 4294967295);
if ((!(($l75 ^ \PHP_INT_MIN) < ($t111 ^ \PHP_INT_MIN)))) { goto B536; }
$l18 = (namespace\__loadI32((((namespace\__loadI32($l0 + 1416)) + (((($l75 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B536:
$t115 = namespace\__loadI64($l0 + 264);
if (((($l18 ^ \PHP_INT_MIN) < ($t115 ^ \PHP_INT_MIN)))) { goto B545; }
namespace\f48(49552460, 127);
namespace\__trap();
B545:
$l18 = ((namespace\__loadI32($l0 + 256)) + ((($l18 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
B292:
namespace\__copy($__bloodpdfEngineM, ($l19 + 696) & 0xFFFFFFFF, $l18, 3128);
F135::run(($l19 + 696) & 0xFFFFFFFF);
$l18 = (namespace\__loadI328U($l19 + 3751));
F471::run(($l19 + 240) & 0xFFFFFFFF, $l26, $l24);
namespace\__storeI64($l19 + 688, (namespace\__loadI64($l19 + 256)));
namespace\__storeI64($l19 + 680, (namespace\__loadI64($l19 + 248)));
namespace\__storeI64($l19 + 672, (namespace\__loadI64($l19 + 240)));
F1619::run(($l19 + 216) & 0xFFFFFFFF, ($l19 + 672) & 0xFFFFFFFF, $l18, (int)(($l68 === $l67)), (int)(($l72 === $l69)));
$l68 = (namespace\__loadI64($l19 + 232));
$l75 = (namespace\__loadI64($l19 + 224));
$l24 = (namespace\__loadI32($l19 + 220));
$l18 = (namespace\__loadI32($l19 + 216));
if ((((namespace\__loadI64($l19 + 688)) < 1))) { goto B575; }
namespace\f64(($l19 + 672) & 0xFFFFFFFF);
B575:
namespace\__storeI64($l19 + 4008, $l68);
namespace\__storeI64($l19 + 4000, $l75);
namespace\__storeI32($l19 + 3996, $l24);
namespace\__storeI32($l19 + 3992, $l18);
F1541::run(($l19 + 3864) & 0xFFFFFFFF, $l1, ($l19 + 3992) & 0xFFFFFFFF, ($l19 + 696) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l19 + 4008)) < 1))) { goto B586; }
namespace\f64(($l19 + 3992) & 0xFFFFFFFF);
B586:
namespace\f865(($l19 + 696) & 0xFFFFFFFF);
$l76 = (namespace\__loadF64($l19 + 3864));
if ((($l74 > $l76))) { goto B593; }
if ((($l76 != $l76))) { goto B593; }
if ((($l74 == $l76))) { goto B600; }
$l74 = $l76;
goto B593;
B600:
$l74 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l76))[1]) & (\unpack('q', \pack('e', $l74))[1]))))[1];
B593:
$t134 = namespace\__loadF64($l19 + 3872);
$l76 = $l71 + $t134;
$l71 = $l76;
B291:
if ((($l73 > $l76))) { continue 1; }
if ((($l76 != $l76))) { continue 1; }
$l73 = (($l73 == $l76)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l76))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1]) : $l76;
continue 1;
}
B263:
$l57 = 0;
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l78 = $l18;
if ((!(($l78 ^ \PHP_INT_MIN) < ($t137 ^ \PHP_INT_MIN)))) { goto B621; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l57 = (namespace\__loadI32((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (($l18 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B621:
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l79 = $l57;
if ((!(($l79 ^ \PHP_INT_MIN) < ($t141 ^ \PHP_INT_MIN)))) { goto B658; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l24 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l57 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F142::run(($l19 + 576) & 0xFFFFFFFF, $l24, $l6);
if (($addr = $l24 + 2744) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t144 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t145 = namespace\__loadI328U((($l24 + 2756) & 0xFFFFFFFF));
$l80 = (F941::run($t144, $t145));
if (($addr = $l24 + 2712) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t147 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t148 = namespace\__loadI328U((($l24 + 2724) & 0xFFFFFFFF));
$l81 = (F941::run($t147, $t148));
$l77 = $l80 + $l81;
$l82 = $l77 * (0.5);
$l60 = 0;
$l74 = $l77;
$l58 = 0;
$l59 = $l8 & 1;
if ((($l59 === 0))) { goto B683; }
$l74 = $l82;
$l58 = 0;
if (($addr = $l12) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) === 0))) { goto B683; }
if ((!namespace\__ltu64(((\is_int($v64 = $l51 + $l62) ? $v64 : namespace\__add64($l51, $l62))), $l51))) { goto B693; }
namespace\f45(928337649, 316);
namespace\__trap();
B693:
if (($addr = $l12 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l72 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l75 = (\is_int($v64 = $l72 + 1) ? $v64 : namespace\__add64($l72, 1));
if ((($l75 === 0))) { goto B646; }
if (($addr = $l12 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l68 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l61 = namespace\__add64($l50, (((($l49 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN))) ? $l49 : $l61));
$l69 = ((($l68 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN))) ? $l68 : $l61;
$l74 = 0.0;
$l67 = $l51;
$l71 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l62 = ((($l69 ^ \PHP_INT_MIN) < ($l67 ^ \PHP_INT_MIN))) ? $l67 : $l69;
$l68 = $l67;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l62 === $l68))) { goto B717; }
if (((($l72 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B722; }
namespace\f20(($l19 + 448) & 0xFFFFFFFF, $l68, 0, $l75, 0);
if (($addr = $l19 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((int)(((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) === 0))) { goto B657; }
if (($addr = $l19 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l70 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l61 = (\is_int($v64 = $l70 + $l23) ? $v64 : namespace\__add64($l70, $l23));
if (((($l61 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN)))) { goto B656; }
if (($addr = $l12 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t163 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l61 ^ \PHP_INT_MIN) < ($t163 ^ \PHP_INT_MIN)))) { goto B655; }
if (($addr = $l12 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l76 = (F945::run(((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (namespace\__mul32((($l61 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF));
if ((($l74 > $l76))) { goto B722; }
if ((($l76 != $l76))) { goto B722; }
if ((($l74 == $l76))) { goto B748; }
$l74 = $l76;
goto B722;
B748:
$l74 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l76))[1]) & (\unpack('q', \pack('e', $l74))[1]))))[1];
B722:
$l68 = (\is_int($v64 = $l68 + 1) ? $v64 : namespace\__add64($l68, 1));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l72 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
namespace\f20(($l19 + 432) & 0xFFFFFFFF, $l67, 0, $l75, 0);
if (($addr = $l19 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((int)(((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) === 0))) { goto B654; }
if (($addr = $l19 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l61 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l62 = (\is_int($v64 = $l61 + $l23) ? $v64 : namespace\__add64($l61, $l23));
if (((($l62 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN)))) { goto B653; }
$l61 = (\is_int($v64 = $l62 + 1) ? $v64 : namespace\__add64($l62, 1));
if ((($l61 === 0))) { goto B652; }
if (($addr = $l12 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l61 ^ \PHP_INT_MIN) < ($t176 ^ \PHP_INT_MIN)))) { goto B651; }
$l67 = $l68;
if (($addr = $l12 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l76 = (F945::run(((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (namespace\__mul32((($l61 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF));
if ((($l71 > $l76))) { continue 1; }
$l67 = $l68;
if ((($l76 != $l76))) { continue 1; }
$l71 = (($l71 == $l76)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l76))[1]) & (\unpack('q', \pack('e', $l71))[1]))))[1]) : $l76;
$l67 = $l68;
continue 1;
B717:
break;
}
$l74 = ($l71 + $l74) * (0.5);
$l58 = 1;
B683:
if (($addr = $l19 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t182 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t183 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l76 = $l74 + ($t182 + $t183);
$l71 = 0.0;
if (($addr = $l24 + 1512) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 2))) { goto B805; }
$l73 = 0.0;
goto B804;
B805:
namespace\f508(($l19 + 416) & 0xFFFFFFFF, ($l24 + 1496) & 0xFFFFFFFF, $l6);
$l73 = 0.0;
if (($addr = $l19 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 1))) { goto B804; }
$t188 = namespace\__loadI64($l19 + 424);
$l73 = \unpack('e', \pack('q', $t188))[1];
$l73 = ((namespace\__loadI328U($l24 + 3037))) ? $l73 : ($l76 + $l73);
$l60 = 1;
B804:
$l63 = 0;
if (($addr = $l24 + 1536) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) === 2))) { goto B826; }
namespace\f508(($l19 + 400) & 0xFFFFFFFF, ($l24 + 1520) & 0xFFFFFFFF, $l6);
if (($addr = $l19 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 1))) { goto B826; }
$t194 = namespace\__loadI64($l19 + 408);
$l71 = \unpack('e', \pack('q', $t194))[1];
$l71 = ((namespace\__loadI328U($l24 + 3037))) ? $l71 : ($l76 + $l71);
$l63 = 1;
B826:
if ((($l22 === 0))) { goto B842; }
$t197 = namespace\__loadI64($l14 + 8);
if ((!(($l23 ^ \PHP_INT_MIN) < ($t197 ^ \PHP_INT_MIN)))) { goto B650; }
$t199 = namespace\__loadI32($l14);
$l64 = ($l2 << (4 & 31)) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($t199 + $l64) & 0xFFFFFFFF))))) { continue 1; }
$t202 = namespace\__loadI64($l15 + 8);
if ((!(($l23 ^ \PHP_INT_MIN) < ($t202 ^ \PHP_INT_MIN)))) { goto B649; }
if (((namespace\__loadI328U((((namespace\__loadI32($l15)) + $l64) & 0xFFFFFFFF))))) { continue 1; }
B842:
if (($addr = $l24 + 1464) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 2))) { goto B643; }
$l83 = (namespace\__loadF64($l24 + 1456));
if (((((int)(($l83 > (0.0)))) === 0))) { goto B643; }
$l68 = (namespace\__loadI64($l14 + 8));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN)))) { goto B648; }
$l64 = (namespace\__loadI32($l14));
$l65 = ($l2 << (4 & 31)) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($l64 + $l65) & 0xFFFFFFFF))))) { goto B642; }
if (((((int)(((namespace\__loadI64($l14 + 16)) === 0))) === 0))) { goto B879; }
namespace\__store24($l19 + 696, 0, $l68, $l64);
F947::run(($l19 + 696) & 0xFFFFFFFF, $l68, $l68, 1856675299);
$l64 = (namespace\__loadI32($l19 + 696));
$l68 = (namespace\__loadI64($l19 + 704));
namespace\__store24($l14, (namespace\__loadI64($l19 + 712)), $l68, $l64);
B879:
$l64 = ($l64 + $l65) & 0xFFFFFFFF;
namespace\__storeF64($l64 + 8, $l83);
namespace\__storeI64($l64, 1);
if (((namespace\__loadI328U($l24 + 3037)))) { goto B642; }
if ((!(($l23 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B647; }
$l64 = ($l34 + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l83 = (namespace\__loadF64($l64));
if ((($l83 > $l76))) { goto B645; }
if ((($l76 != $l76))) { goto B645; }
$l84 = $l76;
if ((($l83 != $l76))) { goto B644; }
$l84 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l76))[1]) & (\unpack('q', \pack('e', $l83))[1]))))[1];
goto B644;
B658:
namespace\f48(928337649, 274);
namespace\__trap();
B657:
namespace\f45(928337649, 348);
namespace\__trap();
B656:
namespace\f45(928337649, 347);
namespace\__trap();
B655:
namespace\f48(928337649, 343);
namespace\__trap();
B654:
namespace\f45(928337649, 369);
namespace\__trap();
B653:
namespace\f45(928337649, 368);
namespace\__trap();
B652:
namespace\f45(928337649, 367);
namespace\__trap();
B651:
namespace\f48(928337649, 363);
namespace\__trap();
B650:
namespace\f48(928337649, 450);
namespace\__trap();
B649:
namespace\f48(928337649, 454);
namespace\__trap();
B648:
namespace\f48(928337649, 475);
namespace\__trap();
B647:
namespace\f48(928337649, 497);
namespace\__trap();
B646:
namespace\f45(928337649, 323);
namespace\__trap();
B645:
$l84 = $l83;
B644:
namespace\__storeF64($l64, $l84);
goto B642;
B643:
namespace\f508(($l19 + 384) & 0xFFFFFFFF, ($l24 + 1448) & 0xFFFFFFFF, $l6);
if (($addr = $l19 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 1))) { goto B966; }
$t230 = namespace\__loadI64($l19 + 392);
$l83 = \unpack('e', \pack('q', $t230))[1];
$l83 = ((namespace\__loadI328U($l24 + 3037))) ? $l83 : ($l76 + $l83);
if ((($l63 === 0))) { goto B965; }
if ((($l83 < $l71))) { goto B965; }
if ((($l71 != $l71))) { goto B965; }
$l84 = $l71;
if ((($l83 != $l71))) { goto B964; }
$l84 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l71))[1]) | (\unpack('q', \pack('e', $l83))[1]))))[1];
goto B964;
B966:
F1620::run(($l19 + 368) & 0xFFFFFFFF, $l26, $l18);
if (($addr = $l19 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 1))) { goto B988; }
F1621::run(($l19 + 352) & 0xFFFFFFFF, $l26, $l18, 1246992);
if (($addr = $l19 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 1))) { goto B642; }
$t240 = namespace\__loadI64($l19 + 360);
$l83 = \unpack('e', \pack('q', $t240))[1];
$l83 = ((namespace\__loadI328U($l24 + 3037))) ? $l83 : ($l76 + $l83);
if ((($l63 === 0))) { goto B1003; }
if ((($l83 < $l71))) { goto B1003; }
if ((($l71 != $l71))) { goto B1003; }
$l84 = $l71;
if ((($l83 != $l71))) { goto B1002; }
$l84 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l71))[1]) | (\unpack('q', \pack('e', $l83))[1]))))[1];
goto B1002;
B1003:
$l84 = $l83;
B1002:
if ((($l60 === 0))) { goto B1019; }
if ((($l84 > $l73))) { goto B1019; }
if ((($l73 != $l73))) { goto B1019; }
$l83 = $l73;
if ((($l84 != $l73))) { goto B1018; }
$l83 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l73))[1]) & (\unpack('q', \pack('e', $l84))[1]))))[1];
goto B1018;
B1019:
$l83 = $l84;
B1018:
if ((($l22 === 0))) { goto B1034; }
if (((((int)(($l83 >= (0.0)))) === 0))) { goto B642; }
B1034:
$l68 = (namespace\__loadI64($l15 + 8));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN)))) { goto B1040; }
$l64 = (namespace\__loadI32($l15));
$l65 = ($l2 << (4 & 31)) & 0xFFFFFFFF;
$l66 = ($l64 + $l65) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l66)))) { goto B1046; }
$l84 = 0.0;
goto B1045;
B1046:
$l84 = (namespace\__loadF64($l66 + 8));
B1045:
if ((($l84 > $l83))) { goto B1060; }
if ((($l83 != $l83))) { goto B1060; }
if ((($l84 == $l83))) { goto B1065; }
$l84 = $l83;
goto B1060;
B1065:
$l84 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l83))[1]) & (\unpack('q', \pack('e', $l84))[1]))))[1];
B1060:
if ((((namespace\__loadI64($l15 + 16)) !== 0))) { goto B1073; }
namespace\__store24($l19 + 696, 0, $l68, $l64);
F947::run(($l19 + 696) & 0xFFFFFFFF, $l68, $l68, 1856675299);
$l64 = (namespace\__loadI32($l19 + 696));
$l68 = (namespace\__loadI64($l19 + 704));
namespace\__store24($l15, (namespace\__loadI64($l19 + 712)), $l68, $l64);
B1073:
$l64 = ($l64 + $l65) & 0xFFFFFFFF;
namespace\__storeF64($l64 + 8, $l84);
namespace\__storeI64($l64, 1);
goto B642;
B1040:
namespace\f48(928337649, 642);
namespace\__trap();
B988:
$l68 = (namespace\__loadI64($l14 + 8));
if (((($l23 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN)))) { goto B1100; }
namespace\f48(928337649, 570);
namespace\__trap();
B1100:
$l64 = (namespace\__loadI32($l14));
$l65 = ($l2 << (4 & 31)) & 0xFFFFFFFF;
if (((namespace\__loadI328U((($l64 + $l65) & 0xFFFFFFFF))))) { goto B642; }
$l72 = (namespace\__loadI64($l19 + 376));
if (((((int)(((namespace\__loadI64($l14 + 16)) === 0))) === 0))) { goto B1116; }
namespace\__store24($l19 + 696, 0, $l68, $l64);
F947::run(($l19 + 696) & 0xFFFFFFFF, $l68, $l68, 1856675299);
$l64 = (namespace\__loadI32($l19 + 696));
$l68 = (namespace\__loadI64($l19 + 704));
namespace\__store24($l14, (namespace\__loadI64($l19 + 712)), $l68, $l64);
B1116:
$l64 = ($l64 + $l65) & 0xFFFFFFFF;
namespace\__storeI64($l64 + 8, $l72);
namespace\__storeI64($l64, 1);
if (((namespace\__loadI328U($l24 + 3037)))) { goto B642; }
if ((!(($l23 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN)))) { goto B1143; }
$l64 = ($l34 + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l83 = (namespace\__loadF64($l64));
if ((($l83 > $l76))) { goto B1142; }
if ((($l76 != $l76))) { goto B1142; }
$l84 = $l76;
if ((($l83 != $l76))) { goto B1141; }
$l84 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l76))[1]) & (\unpack('q', \pack('e', $l83))[1]))))[1];
goto B1141;
B1143:
namespace\f48(928337649, 590);
namespace\__trap();
B1142:
$l84 = $l83;
B1141:
namespace\__storeF64($l64, $l84);
goto B642;
B965:
$l84 = $l83;
B964:
if ((($l60 === 0))) { goto B1170; }
if ((($l84 > $l73))) { goto B1170; }
if ((($l73 != $l73))) { goto B1170; }
$l83 = $l73;
if ((($l84 != $l73))) { goto B1169; }
$l83 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l73))[1]) & (\unpack('q', \pack('e', $l84))[1]))))[1];
goto B1169;
B1170:
$l83 = $l84;
B1169:
if ((($l22 === 0))) { goto B1185; }
if (((((int)(($l83 >= (0.0)))) === 0))) { goto B642; }
B1185:
$l68 = (namespace\__loadI64($l15 + 8));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN)))) { goto B641; }
$l64 = (namespace\__loadI32($l15));
$l65 = ($l2 << (4 & 31)) & 0xFFFFFFFF;
$l66 = ($l64 + $l65) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l66)))) { goto B1196; }
$l84 = 0.0;
goto B1195;
B1196:
$l84 = (namespace\__loadF64($l66 + 8));
B1195:
if ((($l84 > $l83))) { goto B1210; }
if ((($l83 != $l83))) { goto B1210; }
if ((($l84 == $l83))) { goto B1215; }
$l84 = $l83;
goto B1210;
B1215:
$l84 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l83))[1]) & (\unpack('q', \pack('e', $l84))[1]))))[1];
B1210:
if ((((namespace\__loadI64($l15 + 16)) !== 0))) { goto B1223; }
namespace\__store24($l19 + 696, 0, $l68, $l64);
F947::run(($l19 + 696) & 0xFFFFFFFF, $l68, $l68, 1856675299);
$l64 = (namespace\__loadI32($l19 + 696));
$l68 = (namespace\__loadI64($l19 + 704));
namespace\__store24($l15, (namespace\__loadI64($l19 + 712)), $l68, $l64);
B1223:
$l64 = ($l64 + $l65) & 0xFFFFFFFF;
namespace\__storeF64($l64 + 8, $l84);
namespace\__storeI64($l64, 1);
B642:
if (($l22)) { continue 1; }
$l64 = ($l45 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l64) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\unpack('V', $__bloodpdfEngineM, $addr)[1]))) { goto B1248; }
namespace\__storeI32($l64, $l57);
namespace\__storeF64((($l46 + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l76);
B1248:
if ((($l13 > 48))) { goto B633; }
if ((!(($l79 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B633; }
if (($addr = $l24 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 14))) { goto B633; }
if (($addr = $l24 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B633; }
if (($addr = $l24 + 3055) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B633; }
if (($addr = $l24 + 3053) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B633; }
if (($addr = $l24 + 3067) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B633; }
if (($addr = $l24 + 3062) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B633; }
if (($addr = $l38) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B633; }
if (($addr = $l39) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B633; }
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l68 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l78 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN)))) { goto B633; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l65 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l64 = (namespace\__loadI32((((($l65 + ((($l18 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF)));
if ((($l64 === 4294967295))) { goto B633; }
if ((!(($l64 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN)))) { goto B640; }
$l65 = ($l65 + ((($l64 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI32((($l65 + 8) & 0xFFFFFFFF))) !== 4294967295))) { goto B633; }
if ((((namespace\__loadI328U((($l65 + 26) & 0xFFFFFFFF))) !== 2))) { goto B633; }
F873::run(($l19 + 328) & 0xFFFFFFFF, $l26, $l18);
if (($addr = $l19 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l68 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeI64($l19 + 3840, $l68);
if (($addr = $l19 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l72 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeI64($l19 + 3832, $l72);
if (($addr = $l19 + 332) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI32($l19 + 3828, (\unpack('V', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l19 + 328) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l66 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeI32($l19 + 3824, $l66);
$l65 = 1;
$l85 = (int)(($l68 < -6917529027641081856));
if ((((($l85) ? (((($l68 >> 56) & 255)) & 31) : $l72) !== 2))) { goto B1333; }
$l65 = ($l85) ? (($l19 + 3824) & 0xFFFFFFFF) : $l66;
if (($addr = $l65) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('v', $__bloodpdfEngineM, $addr)[1]) === 25716))) { goto B1332; }
$l65 = (int)(((namespace\__loadI3216U($l65)) !== 26740));
B1333:
if ((($l68 < 1))) { goto B1345; }
namespace\f64(($l19 + 3824) & 0xFFFFFFFF);
B1345:
if ((($l65 === 0))) { goto B1331; }
goto B633;
B1332:
if ((($l68 < 1))) { goto B1331; }
namespace\f64(($l19 + 3824) & 0xFFFFFFFF);
B1331:
F471::run(($l19 + 304) & 0xFFFFFFFF, $l26, $l64);
if (($addr = $l19 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l68 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeI64($l19 + 4008, $l68);
if (($addr = $l19 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l72 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeI64($l19 + 4000, $l72);
if (($addr = $l19 + 308) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI32($l19 + 3996, (\unpack('V', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l19 + 304) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l64 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeI32($l19 + 3992, $l64);
if (((((F1622::run(($l19 + 3992) & 0xFFFFFFFF)) & 1) === 0))) { goto B1375; }
$l65 = (int)(($l68 < -6917529027641081856));
$l61 = ($l65) ? (((($l68 >> 56) & 255)) & 31) : $l72;
if (((F1623::run(($l65) ? (($l19 + 3992) & 0xFFFFFFFF) : $l64, $l61)) & 1)) { goto B1374; }
B1375:
if ((($l68 < 1))) { goto B633; }
namespace\f64(($l19 + 3992) & 0xFFFFFFFF);
goto B633;
B1374:
$l18 = ($l21 + ((($l57 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l18) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l66 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((($l66 === 4294967295))) { goto B1391; }
if (($addr = $l18 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l86 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l18 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l84 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
goto B1390;
B1391:
$t359 = namespace\__loadI32($l24 + 1952);
$t360 = namespace\__loadI64((($l24 + 1960) & 0xFFFFFFFF));
$t361 = namespace\__loadI3216U($l24 + 3012);
$t362 = namespace\__loadI328U($l24 + 3049);
$t363 = namespace\__loadF64($l24 + 2960);
$l66 = (F1173::run($l1, $t359, $t360, $t361, $t362, $t363));
F142::run(($l19 + 696) & 0xFFFFFFFF, $l24, 0.0);
F143::run(($l19 + 3904) & 0xFFFFFFFF, $l24);
F507::run(($l19 + 3864) & 0xFFFFFFFF, $l24, 0.0);
$t365 = namespace\__loadF64($l19 + 720);
$t366 = namespace\__loadF64($l19 + 704);
$t367 = namespace\__loadF64($l19 + 3928);
$l76 = ($t365 + $t366) + $t367;
$l83 = 0.0;
$l84 = (namespace\__loadF64($l19 + 3888));
if (((((int)(($l84 >= (0.0)))) === 0))) { goto B1421; }
$l83 = $l84;
if ((($l84 != (0.0)))) { goto B1421; }
$l83 = 0.0;
B1421:
$t371 = namespace\__loadF64($l19 + 3912);
$l84 = $l76 + $t371;
$l76 = (namespace\__loadF64($l19 + 3872));
if (((((int)(($l76 >= (0.0)))) === 0))) { goto B1434; }
if ((($l76 != (0.0)))) { goto B1433; }
B1434:
$l76 = 0.0;
B1433:
namespace\__storeF64($l18 + 8, $l84);
namespace\__storeI32($l18, $l66);
$l86 = $l83 + $l76;
namespace\__storeF64($l18 + 16, $l86);
B1390:
$l76 = 0.0;
$l62 = 0;
$l83 = (F1624::run($l1, $l66, $l24, ($l19 + 3992) & 0xFFFFFFFF));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (($addr = $l19 + 3992) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t376 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 4008) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l70 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l85 = (int)(($l70 < -6917529027641081856));
$l64 = ($l85) ? (($l19 + 3992) & 0xFFFFFFFF) : $t376;
$l65 = ($l62 & 0xFFFFFFFF);
$l18 = ($l64 + $l65) & 0xFFFFFFFF;
$l68 = $l62;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l72 = $l68;
if ((($l61 === $l72))) { goto B1465; }
$l68 = (\is_int($v64 = $l72 + 1) ? $v64 : namespace\__add64($l72, 1));
if (($addr = $l18) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l57 = (\ord($__bloodpdfEngineM[$addr]));
$l18 = ($l18 + 1) & 0xFFFFFFFF;
if ((($l57 !== 32))) { continue 1; }
break;
}
if (((($l72 ^ \PHP_INT_MIN) < ($l62 ^ \PHP_INT_MIN)))) { goto B639; }
if (($addr = $l19 + 4000) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t382 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l70 = ($l85) ? (((($l70 >> 56) & 255)) & 31) : $t382;
if (((($l70 ^ \PHP_INT_MIN) < ($l72 ^ \PHP_INT_MIN)))) { goto B639; }
if ((($l62 === $l70))) { goto B1487; }
$t385 = namespace\__loadI328S((($l64 + $l65) & 0xFFFFFFFF));
if (((($t385 >= 0x80000000 ? $t385 - 0x100000000 : $t385) <= namespace\__s32(4294967231)))) { goto B638; }
B1487:
namespace\__storeI64($l19 + 3984, -5764607523034234880);
namespace\__storeI32($l19 + 3972, 0);
namespace\__storeI64($l19 + 3976, (\is_int($v64 = $l72 - $l62) ? $v64 : namespace\__sub64($l72, $l62)));
namespace\__storeI32($l19 + 3968, ($l64 + $l65) & 0xFFFFFFFF);
$l62 = $l68;
$l87 = (F1624::run($l1, $l66, $l24, ($l19 + 3968) & 0xFFFFFFFF));
if ((($l76 > $l87))) { continue 1; }
$l62 = $l68;
if ((($l87 != $l87))) { continue 1; }
$l76 = (($l76 == $l87)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l87))[1]) & (\unpack('q', \pack('e', $l76))[1]))))[1]) : $l87;
$l62 = $l68;
continue 1;
B1465:
break;
}
if ((($l62 === 0))) { goto B637; }
if (($addr = $l19 + 4000) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t391 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = ($l85) ? (((($l70 >> 56) & 255)) & 31) : $t391;
if ((!(($l68 ^ \PHP_INT_MIN) < ($l62 ^ \PHP_INT_MIN)))) { goto B636; }
namespace\f48(1278931429, 250);
namespace\__trap();
B641:
namespace\f48(928337649, 547);
namespace\__trap();
B640:
namespace\f48(1278931429, 84);
namespace\__trap();
B639:
namespace\f48(1278931429, 223);
namespace\__trap();
B638:
namespace\f52(1278931429, 223);
namespace\__trap();
B637:
if ((($l70 < 1))) { goto B1534; }
namespace\f64(($l19 + 3992) & 0xFFFFFFFF);
B1534:
$l76 = 0.0;
if (((((int)(($l83 >= (0.0)))) === 0))) { goto B635; }
$l76 = $l83;
if ((($l83 != (0.0)))) { goto B635; }
$l76 = 0.0;
goto B635;
B636:
if ((($l68 === $l62))) { goto B1548; }
$t397 = namespace\__loadI328S((($l64 + $l65) & 0xFFFFFFFF));
if (((($t397 >= 0x80000000 ? $t397 - 0x100000000 : $t397) <= namespace\__s32(4294967231)))) { goto B634; }
B1548:
namespace\__storeI64($l19 + 3960, -5764607523034234880);
namespace\__storeI32($l19 + 3948, 0);
namespace\__storeI64($l19 + 3952, (\is_int($v64 = $l68 - $l62) ? $v64 : namespace\__sub64($l68, $l62)));
namespace\__storeI32($l19 + 3944, ($l64 + $l65) & 0xFFFFFFFF);
$l87 = (F1624::run($l1, $l66, $l24, ($l19 + 3944) & 0xFFFFFFFF));
if (($addr = $l19 + 4008) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) < 1))) { goto B1561; }
namespace\f64(($l19 + 3992) & 0xFFFFFFFF);
B1561:
if ((($l76 > $l87))) { goto B635; }
if ((($l87 != $l87))) { goto B635; }
if ((($l76 == $l87))) { goto B1572; }
$l76 = $l87;
goto B635;
B1572:
$l76 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l87))[1]) & (\unpack('q', \pack('e', $l76))[1]))))[1];
B635:
$l76 = $l86 + ($l84 + $l76);
if (((((int)(($l83 >= (0.0)))) === 0))) { goto B1582; }
if ((($l83 != (0.0)))) { goto B1581; }
B1582:
$l83 = 0.0;
B1581:
namespace\__storeI328($l33 + 16, 0);
namespace\__storeI64($l33 + 8, 0);
namespace\__storeI64($l33, 0);
namespace\__storeF64($l19 + 536, $l76);
namespace\__storeF64($l19 + 544, $l86 + ($l84 + $l83));
goto B632;
B634:
namespace\f52(1278931429, 250);
namespace\__trap();
B633:
F1625::run(($l19 + 536) & 0xFFFFFFFF, $l0, $l1, $l18, $l13, 1);
B632:
if ((($l58 === 0))) { goto B1603; }
if (($addr = $l19 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t408 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l76 = $l74 + ($t408 - $l77);
if (((((int)(($l76 >= (0.0)))) === 0))) { goto B1606; }
if ((($l76 != (0.0)))) { goto B1602; }
B1606:
$l76 = 0.0;
goto B1602;
B1603:
$l84 = 0.0;
$l76 = 0.0;
if ((($l59 === 0))) { goto B1620; }
$l76 = 0.0;
if (($l2)) { goto B1620; }
$l76 = ($l10 - $l80) * (0.5);
if (((((int)(($l76 >= (0.0)))) === 0))) { goto B1626; }
if ((($l76 != (0.0)))) { goto B1620; }
B1626:
$l76 = 0.0;
B1620:
$l83 = ($l59) ? $l82 : (0.0);
if ((($l59 === 0))) { goto B1636; }
if ((namespace\__ltu64(((\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1))), $l36))) { goto B1636; }
$l84 = ($l11 - $l81) * (0.5);
if (((((int)(($l84 >= (0.0)))) === 0))) { goto B1641; }
if ((($l84 != (0.0)))) { goto B1636; }
B1641:
$l84 = 0.0;
B1636:
$l83 = (namespace\__loadF64($l19 + 536)) - $l83;
if (((((int)(($l83 >= (0.0)))) === 0))) { goto B1651; }
if ((($l83 != (0.0)))) { goto B1650; }
B1651:
$l83 = 0.0;
B1650:
$l76 = $l84 + ($l76 + $l83);
B1602:
$l76 = (($l76 <= (0.0))) ? $l76 : ((\ceil((($l76 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
if ((($l58 === 0))) { goto B1665; }
if (($addr = $l19 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t423 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l77 = $l74 + ($t423 - $l77);
goto B1664;
B1665:
$l77 = 0.0;
$l74 = 0.0;
if ((($l59 === 0))) { goto B1675; }
$l74 = 0.0;
if (($l2)) { goto B1675; }
$l74 = ($l10 - $l80) * (0.5);
if (((((int)(($l74 >= (0.0)))) === 0))) { goto B1681; }
if ((($l74 != (0.0)))) { goto B1675; }
B1681:
$l74 = 0.0;
B1675:
$l82 = ($l59) ? $l82 : (0.0);
if ((($l59 === 0))) { goto B1691; }
if ((namespace\__ltu64(((\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1))), $l36))) { goto B1691; }
$l77 = ($l11 - $l81) * (0.5);
if (((((int)(($l77 >= (0.0)))) === 0))) { goto B1696; }
if ((($l77 != (0.0)))) { goto B1691; }
B1696:
$l77 = 0.0;
B1691:
$t432 = namespace\__loadF64($l19 + 544);
$l77 = $l77 + ($l74 + ($t432 - $l82));
B1664:
$l74 = $l76;
if ((($l76 > $l77))) { goto B1709; }
$l74 = $l76;
if ((($l77 != $l77))) { goto B1709; }
if ((($l76 == $l77))) { goto B1715; }
$l74 = $l77;
goto B1709;
B1715:
$l74 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l77))[1]) & (\unpack('q', \pack('e', $l76))[1]))))[1];
B1709:
$l74 = (($l74 <= (0.0))) ? $l74 : ((\ceil((($l74 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
if ((($l60 === 0))) { goto B1728; }
if ((($l76 > $l73))) { goto B1727; }
if ((($l73 != $l73))) { goto B1727; }
$l77 = $l73;
if ((($l76 != $l73))) { goto B1726; }
$l77 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l73))[1]) & (\unpack('q', \pack('e', $l76))[1]))))[1];
goto B1726;
B1728:
if (($l63)) { goto B1725; }
goto B1724;
B1727:
$l77 = $l76;
B1726:
if ((($l74 > $l73))) { goto B1748; }
if ((($l73 != $l73))) { goto B1748; }
$l76 = $l73;
if ((($l74 != $l73))) { goto B1747; }
$l76 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l73))[1]) & (\unpack('q', \pack('e', $l74))[1]))))[1];
goto B1747;
B1748:
$l76 = $l74;
B1747:
if (($l63)) { goto B1761; }
$l74 = $l76;
$l76 = $l77;
goto B1724;
B1761:
if ((($l73 > $l71))) { goto B1768; }
if ((($l71 != $l71))) { goto B1768; }
if ((($l73 != $l71))) { goto B1773; }
$l71 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l71))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1];
B1773:
$l74 = $l76;
$l76 = $l77;
goto B1725;
B1768:
$l74 = $l76;
$l76 = $l77;
$l71 = $l73;
B1725:
if ((($l76 < $l71))) { goto B1787; }
if ((($l71 != $l71))) { goto B1787; }
$l73 = $l71;
if ((($l76 != $l71))) { goto B1786; }
$l73 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l71))[1]) | (\unpack('q', \pack('e', $l76))[1]))))[1];
goto B1786;
B1787:
$l73 = $l76;
B1786:
if ((($l74 < $l71))) { goto B1800; }
if ((($l71 != $l71))) { goto B1800; }
if ((($l74 == $l71))) { goto B1805; }
$l74 = $l71;
goto B1800;
B1805:
$l74 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l71))[1]) | (\unpack('q', \pack('e', $l74))[1]))))[1];
B1800:
$l76 = $l73;
B1724:
$l18 = ($l2 << (3 & 31)) & 0xFFFFFFFF;
$l24 = ($l32 + $l18) & 0xFFFFFFFF;
if (($addr = $l24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l71 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if ((($l71 > $l76))) { goto B1815; }
if ((($l76 != $l76))) { goto B1815; }
if ((($l71 == $l76))) { goto B1825; }
$l71 = $l76;
goto B1815;
B1825:
$l71 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l76))[1]) & (\unpack('q', \pack('e', $l71))[1]))))[1];
B1815:
namespace\__storeF64($l24, $l71);
if ((!(($l23 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B1834; }
$l24 = ($l30 + $l18) & 0xFFFFFFFF;
if (($addr = $l24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l76 = (\unpack('e', $__bloodpdfEngineM, $addr)[1]);
if ((($l76 > $l74))) { goto B1837; }
if ((($l74 != $l74))) { goto B1837; }
if ((($l76 == $l74))) { goto B1846; }
$l76 = $l74;
goto B1837;
B1846:
$l76 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l74))[1]) & (\unpack('q', \pack('e', $l76))[1]))))[1];
B1837:
namespace\__storeF64($l24, $l76);
continue 1;
B1834:
namespace\f48(928337649, 881);
namespace\__trap();
B262:
F942::run(($l19 + 608) & 0xFFFFFFFF, $l0, $l1, $l18, $l13);
B261:
$l73 = 0.0;
if (((($l8 & 1) === 0))) { goto B1864; }
if ((((namespace\__loadI328U($l12)) === 0))) { goto B1864; }
if ((!namespace\__ltu64(((\is_int($v64 = $l51 + $l62) ? $v64 : namespace\__add64($l51, $l62))), $l51))) { goto B1870; }
namespace\f45(928337649, 167);
namespace\__trap();
B1870:
$l72 = (namespace\__loadI64($l12 + 64));
$l75 = (\is_int($v64 = $l72 + 1) ? $v64 : namespace\__add64($l72, 1));
if ((($l75 === 0))) { goto B179; }
$l68 = (namespace\__loadI64($l12 + 56));
$l61 = namespace\__add64($l50, (((($l49 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN))) ? $l49 : $l61));
$l69 = ((($l68 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN))) ? $l68 : $l61;
$l74 = 0.0;
$l67 = $l51;
$l71 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l62 = ((($l69 ^ \PHP_INT_MIN) < ($l67 ^ \PHP_INT_MIN))) ? $l67 : $l69;
$l68 = $l67;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l62 === $l68))) { goto B1892; }
if (((($l72 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B1897; }
namespace\f20(($l19 + 160) & 0xFFFFFFFF, $l68, 0, $l75, 0);
if (((((int)(((namespace\__loadI64($l19 + 168)) === 0))) === 0))) { goto B1863; }
$l70 = (namespace\__loadI64($l19 + 160));
$l61 = (\is_int($v64 = $l70 + $l23) ? $v64 : namespace\__add64($l70, $l23));
if (((($l61 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN)))) { goto B200; }
$t476 = namespace\__loadI64($l12 + 40);
if ((!(($l61 ^ \PHP_INT_MIN) < ($t476 ^ \PHP_INT_MIN)))) { goto B199; }
$l76 = (F945::run(((namespace\__loadI32($l12 + 32)) + (namespace\__mul32((($l61 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF));
if ((($l74 > $l76))) { goto B1897; }
if ((($l76 != $l76))) { goto B1897; }
if ((($l74 == $l76))) { goto B1919; }
$l74 = $l76;
goto B1897;
B1919:
$l74 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l76))[1]) & (\unpack('q', \pack('e', $l74))[1]))))[1];
B1897:
$l68 = (\is_int($v64 = $l68 + 1) ? $v64 : namespace\__add64($l68, 1));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l72 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
namespace\f20(($l19 + 144) & 0xFFFFFFFF, $l67, 0, $l75, 0);
if (((((int)(((namespace\__loadI64($l19 + 152)) === 0))) === 0))) { goto B198; }
$l61 = (namespace\__loadI64($l19 + 144));
$l62 = (\is_int($v64 = $l61 + $l23) ? $v64 : namespace\__add64($l61, $l23));
if (((($l62 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN)))) { goto B197; }
$l61 = (\is_int($v64 = $l62 + 1) ? $v64 : namespace\__add64($l62, 1));
if ((($l61 === 0))) { goto B196; }
$t489 = namespace\__loadI64($l12 + 40);
if ((!(($l61 ^ \PHP_INT_MIN) < ($t489 ^ \PHP_INT_MIN)))) { goto B195; }
$l67 = $l68;
$l76 = (F945::run(((namespace\__loadI32($l12 + 32)) + (namespace\__mul32((($l61 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF));
if ((($l71 > $l76))) { continue 1; }
$l67 = $l68;
if ((($l76 != $l76))) { continue 1; }
$l71 = (($l71 == $l76)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l76))[1]) & (\unpack('q', \pack('e', $l71))[1]))))[1]) : $l76;
$l67 = $l68;
continue 1;
B1892:
break;
}
$l73 = ($l71 + $l74) * (0.5);
B1864:
$l18 = ($l2 << (3 & 31)) & 0xFFFFFFFF;
$l24 = ($l32 + $l18) & 0xFFFFFFFF;
$l71 = (namespace\__loadF64($l24));
$l76 = (namespace\__loadF64($l19 + 608));
$l74 = $l73 + $l76;
$l74 = (($l74 <= (0.0))) ? $l74 : ((\ceil((($l74 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
if ((($l71 > $l74))) { goto B1964; }
if ((($l74 != $l74))) { goto B1964; }
if ((($l71 == $l74))) { goto B1977; }
$l71 = $l74;
goto B1964;
B1977:
$l71 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l74))[1]) & (\unpack('q', \pack('e', $l71))[1]))))[1];
B1964:
namespace\__storeF64($l24, $l71);
if ((!(($l23 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B194; }
$l24 = ($l30 + $l18) & 0xFFFFFFFF;
$l74 = (namespace\__loadF64($l24));
$l71 = (namespace\__loadF64($l19 + 616));
if ((($l76 > $l71))) { goto B1991; }
if ((($l71 != $l71))) { goto B1991; }
if ((($l76 == $l71))) { goto B1998; }
$l76 = $l71;
goto B1991;
B1998:
$l76 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l71))[1]) & (\unpack('q', \pack('e', $l76))[1]))))[1];
B1991:
$l76 = $l73 + $l76;
$l76 = (($l76 <= (0.0))) ? $l76 : ((\ceil((($l76 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
if ((($l74 > $l76))) { goto B2006; }
if ((($l76 != $l76))) { goto B2006; }
if ((($l74 == $l76))) { goto B2013; }
$l74 = $l76;
goto B2006;
B2013:
$l74 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l76))[1]) & (\unpack('q', \pack('e', $l74))[1]))))[1];
B2006:
namespace\__storeF64($l24, $l74);
continue 1;
B1863:
break;
}
namespace\f45(928337649, 199);
namespace\__trap();
B200:
namespace\f45(928337649, 198);
namespace\__trap();
B199:
namespace\f48(928337649, 194);
namespace\__trap();
B198:
namespace\f45(928337649, 220);
namespace\__trap();
B197:
namespace\f45(928337649, 219);
namespace\__trap();
B196:
namespace\f45(928337649, 218);
namespace\__trap();
B195:
namespace\f48(928337649, 214);
namespace\__trap();
B194:
namespace\f48(928337649, 253);
namespace\__trap();
B183:
namespace\f45(928337649, 81);
namespace\__trap();
B180:
namespace\f48(928337649, 76);
namespace\__trap();
B179:
namespace\f45(928337649, 174);
namespace\__trap();
B176:
if (($l22)) { goto B2063; }
if ((!((127 ^ \PHP_INT_MIN) < ($l43 ^ \PHP_INT_MIN)))) { goto B2063; }
$l23 = (namespace\__loadI64($l37));
if ((($l23 === 0))) { goto B2063; }
$l72 = ((($l23 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN))) ? $l23 : $l36;
$l23 = 0;
$l54 = 40;
$l57 = $l45;
$l58 = $l46;
$l18 = $l32;
$l2 = $l30;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l72 === $l23))) { goto B2063; }
$l24 = ((namespace\__loadI32($l0 + 3368)) + $l54) & 0xFFFFFFFF;
$l68 = (namespace\__loadI64((($l24 + 4294967272) & 0xFFFFFFFF)));
$t516 = namespace\__loadI64((($l24 + 4294967264) & 0xFFFFFFFF));
$l60 = (int)((((($l68 < -6917529027641081856)) ? (((($l68 >> 56) & 255)) & 31) : $t516) === 0));
if ((($l60 === 0))) { goto B2084; }
$l68 = (namespace\__loadI64($l24));
$t519 = namespace\__loadI64((($l24 + 4294967288) & 0xFFFFFFFF));
if (((((($l68 < -6917529027641081856)) ? (((($l68 >> 56) & 255)) & 31) : $t519) === 0))) { goto B2083; }
B2084:
$t521 = namespace\__loadI64($l0 + 264);
$l59 = (namespace\__loadI32($l57));
if ((!(($l59 ^ \PHP_INT_MIN) < ($t521 ^ \PHP_INT_MIN)))) { goto B2062; }
$l59 = ((namespace\__loadI32($l0 + 256)) + ((($l59 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l76 = (namespace\__loadF64($l58));
if (($l60)) { goto B2108; }
F1541::run(($l19 + 696) & 0xFFFFFFFF, $l1, ($l24 + 4294967256) & 0xFFFFFFFF, $l59);
$l71 = (namespace\__loadF64($l18));
$t528 = namespace\__loadF64($l19 + 696);
$l74 = $l76 + $t528;
$l74 = (($l74 <= (0.0))) ? $l74 : ((\ceil((($l74 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
if ((($l71 > $l74))) { goto B2112; }
if ((($l74 != $l74))) { goto B2112; }
if ((($l71 == $l74))) { goto B2122; }
$l71 = $l74;
goto B2112;
B2122:
$l71 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l74))[1]) & (\unpack('q', \pack('e', $l71))[1]))))[1];
B2112:
namespace\__storeF64($l18, $l71);
if ((!(($l23 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B2061; }
$l71 = (namespace\__loadF64($l2));
$t534 = namespace\__loadF64($l19 + 704);
$l74 = $l76 + $t534;
$l74 = (($l74 <= (0.0))) ? $l74 : ((\ceil((($l74 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
if ((($l71 > $l74))) { goto B2133; }
if ((($l74 != $l74))) { goto B2133; }
if ((($l71 == $l74))) { goto B2143; }
$l71 = $l74;
goto B2133;
B2143:
$l71 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l74))[1]) & (\unpack('q', \pack('e', $l71))[1]))))[1];
B2133:
namespace\__storeF64($l2, $l71);
B2108:
$l68 = (namespace\__loadI64($l24));
$t539 = namespace\__loadI64((($l24 + 4294967288) & 0xFFFFFFFF));
if (((((($l68 < -6917529027641081856)) ? (((($l68 >> 56) & 255)) & 31) : $t539) === 0))) { goto B2083; }
F1541::run(($l19 + 696) & 0xFFFFFFFF, $l1, ($l24 + 4294967280) & 0xFFFFFFFF, $l59);
$l71 = (namespace\__loadF64($l18));
$t542 = namespace\__loadF64($l19 + 696);
$l74 = $l76 + $t542;
$l74 = (($l74 <= (0.0))) ? $l74 : ((\ceil((($l74 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
if ((($l71 > $l74))) { goto B2159; }
if ((($l74 != $l74))) { goto B2159; }
if ((($l71 == $l74))) { goto B2169; }
$l71 = $l74;
goto B2159;
B2169:
$l71 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l74))[1]) & (\unpack('q', \pack('e', $l71))[1]))))[1];
B2159:
namespace\__storeF64($l18, $l71);
if ((!(($l23 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B2060; }
$l74 = (namespace\__loadF64($l2));
$t548 = namespace\__loadF64($l19 + 704);
$l76 = $l76 + $t548;
$l76 = (($l76 <= (0.0))) ? $l76 : ((\ceil((($l76 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
if ((($l74 > $l76))) { goto B2180; }
if ((($l76 != $l76))) { goto B2180; }
if ((($l74 == $l76))) { goto B2190; }
$l74 = $l76;
goto B2180;
B2190:
$l74 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l76))[1]) & (\unpack('q', \pack('e', $l74))[1]))))[1];
B2180:
namespace\__storeF64($l2, $l74);
B2083:
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
$l54 = ($l54 + 48) & 0xFFFFFFFF;
$l57 = ($l57 + 4) & 0xFFFFFFFF;
$l58 = ($l58 + 8) & 0xFFFFFFFF;
$l18 = ($l18 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
B2063:
if (($l44)) { goto B2209; }
namespace\f85($l46);
namespace\f85($l45);
B2209:
$l23 = (\is_int($v64 = $l41 + $l43) ? $v64 : namespace\__add64($l41, $l43));
if (((($l23 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN)))) { goto B2059; }
$l41 = $l23;
continue 2;
B2062:
namespace\f48(928337649, 923);
namespace\__trap();
B2061:
namespace\f48(928337649, 965);
namespace\__trap();
B2060:
namespace\f48(928337649, 1002);
namespace\__trap();
B2059:
namespace\f45(928337649, 1014);
namespace\__trap();
B175:
$l49 = (\is_int($v64 = $l49 + -1) ? $v64 : namespace\__add64($l49, -1));
$l50 = (\is_int($v64 = $l50 + 1) ? $v64 : namespace\__add64($l50, 1));
$l23 = $l52;
continue 1;
}
B131:
break;
}
if ((($l20 === 0))) { goto B126; }
B127:
namespace\f85($l21);
B126:
$l62 = (namespace\__loadI64($l19 + 656));
if ((($l62 === 0))) { goto B2248; }
$l54 = (namespace\__loadI32($l19 + 648));
$l2 = $l54;
$l23 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l23 !== $l62))) { goto B2261; }
$l57 = (namespace\__loadI32($l0 + 264));
$l55 = (namespace\__loadI64($l0 + 1424));
$l22 = (namespace\__loadI32($l17));
$l51 = (namespace\__loadI64($l17 + 8));
$l36 = (namespace\__loadI64($l16 + 8));
$l58 = $l9 & 1;
$l61 = 0;
goto B2260;
B2261:
$l24 = ($l54 + (namespace\__mul32((($l23 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
namespace\__storeI64($l19 + 504, (namespace\__loadI64($l24 + 22)));
namespace\__storeI64($l19 + 512, (namespace\__loadI64($l24 + 30)));
namespace\__storeI64($l19 + 520, (namespace\__loadI64($l24 + 38)));
namespace\__storeI3216($l19 + 528, (namespace\__loadI3216U($l24 + 46)));
$l68 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
$l57 = (namespace\__loadI32($l24 + 16));
$l72 = (namespace\__loadI64($l24 + 8));
$l58 = ($l72 & 0xFFFFFFFF);
$l56 = (namespace\__loadI64($l24));
$l59 = ($l56 & 0xFFFFFFFF);
$l60 = (((($l72 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l63 = (((($l56 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l64 = (namespace\__loadI3216U($l24 + 20));
$l18 = $l64 & 65535;
$l24 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l23 === 0))) === 0))) { goto B2304; }
$l23 = 0;
goto B2259;
B2304:
if ((((namespace\__loadI3216U((($l24 + 20) & 0xFFFFFFFF))) <= $l18))) { goto B2259; }
namespace\__copy($__bloodpdfEngineM, ($l24 + 48) & 0xFFFFFFFF, $l24, 48);
$l23 = (\is_int($v64 = $l23 + -1) ? $v64 : namespace\__add64($l23, -1));
$l24 = ($l24 + 4294967248) & 0xFFFFFFFF;
continue 1;
}
B2260:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l61 === $l62))) { goto B2327; }
$l24 = 0;
$l18 = ((namespace\__loadI32($l19 + 648)) + (namespace\__mul32((($l61 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$l2 = (namespace\__loadI32($l18));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l55 ^ \PHP_INT_MIN)))) { goto B2331; }
$l24 = (namespace\__loadI32((((namespace\__loadI32($l0 + 1416)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B2331:
if ((($l24 < $l57))) { goto B2326; }
namespace\f48(928337649, 1103);
namespace\__trap();
B2327:
$l4 = (namespace\__loadI32($l16));
$l67 = (namespace\__loadI64($l19 + 656));
$l66 = $l8 & 1;
$l75 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l75 === $l67))) { goto B2366; }
$l18 = 0;
$t585 = namespace\__loadI64($l0 + 1424);
$l24 = ((namespace\__loadI32($l19 + 648)) + (namespace\__mul32((($l75 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$l64 = (namespace\__loadI32($l24));
if ((!(($l64 ^ \PHP_INT_MIN) < ($t585 ^ \PHP_INT_MIN)))) { goto B2370; }
$l18 = (namespace\__loadI32((((namespace\__loadI32($l0 + 1416)) + (($l64 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B2370:
$t591 = namespace\__loadI64($l0 + 264);
if (((($l18 ^ \PHP_INT_MIN) < ($t591 ^ \PHP_INT_MIN)))) { goto B2365; }
namespace\f48(928337649, 1296);
namespace\__trap();
B2366:
if (((((int)(((namespace\__loadI64($l19 + 664)) === 0))) === 0))) { goto B2247; }
goto B2246;
B2365:
$t595 = namespace\__loadI6416U($l24 + 20);
$l54 = (namespace\__loadI32($l24 + 4));
$l68 = $l54;
$l23 = (\is_int($v64 = $t595 + $l68) ? $v64 : namespace\__add64($t595, $l68));
$l62 = ((($l23 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN))) ? $l23 : $l36;
$l23 = (namespace\__loadI64($l24 + 40));
$l53 = (namespace\__loadI64($l24 + 32));
$l59 = ((namespace\__loadI32($l0 + 256)) + ((($l18 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F142::run(($l19 + 472) & 0xFFFFFFFF, $l59, $l6);
$t600 = namespace\__loadF64($l59 + 2744);
$t601 = namespace\__loadI328U((($l59 + 2756) & 0xFFFFFFFF));
$t602 = F941::run($t600, $t601);
$t603 = namespace\__loadF64($l59 + 2712);
$t604 = namespace\__loadI328U((($l59 + 2724) & 0xFFFFFFFF));
$t605 = F941::run($t603, $t604);
$l71 = $t602 + $t605;
$l24 = 0;
$l11 = 0.0;
if (($l66)) { goto B2416; }
$l77 = 0.0;
$l76 = $l71;
goto B2415;
B2416:
$l77 = $l71 * (0.5);
if (((namespace\__loadI328U($l12)))) { goto B2424; }
$l76 = $l77;
goto B2415;
B2424:
$l23 = (\is_int($v64 = $l53 + $l23) ? $v64 : namespace\__add64($l53, $l23));
if ((!(($l23 ^ \PHP_INT_MIN) < ($l53 ^ \PHP_INT_MIN)))) { goto B2431; }
namespace\f45(928337649, 1338);
namespace\__trap();
B2431:
$l72 = (namespace\__loadI64($l12 + 64));
$l55 = (\is_int($v64 = $l72 + 1) ? $v64 : namespace\__add64($l72, 1));
if ((($l55 === 0))) { goto B2353; }
$l56 = (namespace\__loadI64($l12 + 56));
$l23 = ((($l23 ^ \PHP_INT_MIN) < ($l56 ^ \PHP_INT_MIN))) ? $l23 : $l56;
$l61 = ((($l23 ^ \PHP_INT_MIN) < ($l53 ^ \PHP_INT_MIN))) ? $l53 : $l23;
$l74 = 0.0;
$l73 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l23 = $l53;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l61 === $l23))) { goto B2452; }
if (((($l72 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN)))) { goto B2457; }
namespace\f20(($l19 + 112) & 0xFFFFFFFF, $l23, 0, $l55, 0);
if (((((int)(((namespace\__loadI64($l19 + 120)) === 0))) === 0))) { goto B2354; }
$l70 = (namespace\__loadI64($l19 + 112));
$l56 = (\is_int($v64 = $l70 + $l68) ? $v64 : namespace\__add64($l70, $l68));
if (((($l56 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN)))) { goto B2355; }
$t619 = namespace\__loadI64($l12 + 40);
if ((!(($l56 ^ \PHP_INT_MIN) < ($t619 ^ \PHP_INT_MIN)))) { goto B2356; }
$l76 = (F945::run(((namespace\__loadI32($l12 + 32)) + (namespace\__mul32((($l56 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF));
if ((($l74 > $l76))) { goto B2457; }
if ((($l76 != $l76))) { goto B2457; }
if ((($l74 == $l76))) { goto B2479; }
$l74 = $l76;
goto B2457;
B2479:
$l74 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l76))[1]) & (\unpack('q', \pack('e', $l74))[1]))))[1];
B2457:
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
if (((($l72 ^ \PHP_INT_MIN) < ($l62 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
namespace\f20(($l19 + 96) & 0xFFFFFFFF, $l53, 0, $l55, 0);
if (((((int)(((namespace\__loadI64($l19 + 104)) === 0))) === 0))) { goto B2357; }
$l70 = (namespace\__loadI64($l19 + 96));
$l56 = (\is_int($v64 = $l70 + $l62) ? $v64 : namespace\__add64($l70, $l62));
if (((($l56 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN)))) { goto B2358; }
$t631 = namespace\__loadI64($l12 + 40);
if ((!(($l56 ^ \PHP_INT_MIN) < ($t631 ^ \PHP_INT_MIN)))) { goto B2359; }
$l53 = $l23;
$l76 = (F945::run(((namespace\__loadI32($l12 + 32)) + (namespace\__mul32((($l56 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF));
if ((($l73 > $l76))) { continue 1; }
$l53 = $l23;
if ((($l76 != $l76))) { continue 1; }
$l73 = (($l73 == $l76)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l76))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1]) : $l76;
$l53 = $l23;
continue 1;
B2452:
break;
}
$l76 = ($l73 + $l74) * (0.5);
$l24 = 1;
B2415:
$l74 = (namespace\__loadF64($l19 + 480));
$l73 = (namespace\__loadF64($l19 + 496));
if ((!namespace\__ltu64(((\is_int($v64 = $l68 + 1) ? $v64 : namespace\__add64($l68, 1))), $l62))) { goto B2526; }
$l23 = (\is_int($v64 = $l62 - $l68) ? $v64 : namespace\__sub64($l62, $l68));
$l72 = (\is_int($v64 = $l23 + -1) ? $v64 : namespace\__add64($l23, -1));
if (((($l23 ^ \PHP_INT_MIN) < ($l72 ^ \PHP_INT_MIN)))) { goto B2360; }
$l11 = $l7 * (namespace\__u64tof($l72));
B2526:
$l75 = (\is_int($v64 = $l75 + 1) ? $v64 : namespace\__add64($l75, 1));
$l86 = $l76 + ($l73 + $l74);
if (((($l9 & 1) === 0))) { goto B2538; }
if ((((namespace\__loadI328U($l59 + 1464)) === 2))) { continue 1; }
namespace\f508(($l19 + 32) & 0xFFFFFFFF, ($l59 + 1448) & 0xFFFFFFFF, $l6);
if ((((namespace\__loadI64($l19 + 32)) !== 1))) { goto B2546; }
$l23 = (namespace\__loadI64($l19 + 40));
goto B2545;
B2546:
F1620::run(($l19 + 16) & 0xFFFFFFFF, $l26, $l64);
if ((((namespace\__loadI64($l19 + 16)) !== 0))) { continue 1; }
F1621::run($l19, $l26, $l64, 1246992);
if ((((namespace\__loadI64($l19)) !== 1))) { continue 1; }
$l23 = (namespace\__loadI64($l19 + 8));
B2545:
$l76 = \unpack('e', \pack('q', $l23))[1];
$l76 = (((namespace\__loadI328U($l59 + 3037))) ? $l76 : ($l86 + $l76)) - $l11;
if (((((int)(($l76 >= (0.0)))) === 0))) { goto B2566; }
if ((($l76 != (0.0)))) { goto B2565; }
B2566:
$l76 = 0.0;
B2565:
$l23 = (\is_int($v64 = $l62 - $l68) ? $v64 : namespace\__sub64($l62, $l68));
if (((($l62 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B2361; }
if ((($l23 === 0))) { continue 1; }
$l72 = ((($l68 ^ \PHP_INT_MIN) < ($l62 ^ \PHP_INT_MIN))) ? $l62 : $l68;
$l76 = namespace\__fdiv($l76, (namespace\__u64tof($l23)));
$l2 = (namespace\__loadI32($l14));
$l54 = (namespace\__loadI32($l15));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l23 = (namespace\__loadI64($l14 + 8));
$l56 = ((($l23 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN))) ? $l68 : $l23;
$l18 = ($l68 & 0xFFFFFFFF);
$l24 = ($l18 << (4 & 31)) & 0xFFFFFFFF;
$l61 = (namespace\__loadI64($l15 + 8));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l72 === $l68))) { continue 3; }
if ((($l56 === $l68))) { goto B2362; }
$l23 = (\is_int($v64 = $l68 + 1) ? $v64 : namespace\__add64($l68, 1));
if (((namespace\__loadI328U((($l2 + $l24) & 0xFFFFFFFF))))) { goto B2605; }
if ((!(($l68 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN)))) { goto B2537; }
if ((((namespace\__loadI328U((($l54 + $l24) & 0xFFFFFFFF))) === 0))) { goto B2604; }
B2605:
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l68 = $l23;
continue 1;
B2604:
break;
}
if ((((namespace\__loadI64($l15 + 16)) !== 0))) { goto B2622; }
namespace\__store24($l19 + 696, 0, $l61, $l54);
F947::run(($l19 + 696) & 0xFFFFFFFF, $l61, $l61, 1856675299);
$l54 = (namespace\__loadI32($l19 + 696));
$l68 = (namespace\__loadI64($l19 + 704));
namespace\__store24($l15, (namespace\__loadI64($l19 + 712)), $l68, $l54);
B2622:
$l24 = ($l54 + (($l18 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
namespace\__storeF64($l24 + 8, $l76);
namespace\__storeI64($l24, 1);
$l68 = $l23;
continue 1;
}
B2538:
F1625::run(($l19 + 696) & 0xFFFFFFFF, $l0, $l1, $l64, $l13, 1);
$t673 = namespace\__loadF64($l19 + 696);
$l76 = ($l24) ? ($l71 - $l76) : $l77;
$l84 = ($t673 - $l76) - $l11;
if (((((int)(($l84 >= (0.0)))) === 0))) { goto B2650; }
if ((($l84 != (0.0)))) { goto B2649; }
B2650:
$l84 = 0.0;
B2649:
$l10 = $l84;
$l76 = ((namespace\__loadF64($l19 + 704)) - $l76) - $l11;
if ((($l84 > $l76))) { goto B2662; }
$l10 = $l84;
if ((($l76 != $l76))) { goto B2662; }
if ((($l84 == $l76))) { goto B2670; }
$l10 = $l76;
goto B2662;
B2670:
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l76))[1]) & (\unpack('q', \pack('e', $l84))[1]))))[1];
B2662:
$l61 = ((($l68 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN))) ? $l51 : $l68;
$l8 = (int)((($l68 ^ \PHP_INT_MIN) < ($l62 ^ \PHP_INT_MIN)));
$l72 = ($l8) ? $l62 : $l68;
$l69 = (namespace\__loadI64($l14 + 8));
$l56 = ((($l68 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN))) ? $l69 : $l68;
$l58 = (namespace\__loadI32($l15));
$l70 = (namespace\__loadI64($l15 + 8));
$l57 = (namespace\__loadI32($l14));
$l53 = 0;
$l83 = 0.0;
$l24 = ($l54 << (3 & 31)) & 0xFFFFFFFF;
$l60 = ($l4 + $l24) & 0xFFFFFFFF;
$l18 = $l60;
$l63 = ($l22 + $l24) & 0xFFFFFFFF;
$l2 = $l63;
$l65 = ($l54 << (4 & 31)) & 0xFFFFFFFF;
$l24 = $l65;
$l23 = $l68;
$l81 = 0.0;
$l55 = 0;
$l82 = 0.0;
$l77 = 0.0;
$l73 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l72 === $l23))) { goto B2726; }
if ((($l61 === $l23))) { goto B2725; }
if ((($l56 === $l23))) { goto B2724; }
$l74 = (namespace\__loadF64($l18));
$l71 = (namespace\__loadF64($l2));
$l54 = ($l57 + $l24) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l54)) !== 1))) { goto B2737; }
$t691 = namespace\__loadF64((($l54 + 8) & 0xFFFFFFFF));
$l76 = $l6 * (namespace\__fdiv($t691, (100.0)));
if ((($l74 > $l76))) { goto B2708; }
if ((($l76 != $l76))) { goto B2708; }
if ((($l74 != $l76))) { goto B2707; }
$l76 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l76))[1]) & (\unpack('q', \pack('e', $l74))[1]))))[1];
goto B2707;
B2737:
if (((($l23 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN)))) { goto B2753; }
namespace\f48(928337649, 1626);
namespace\__trap();
B2753:
$l54 = ($l58 + $l24) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l54)) === 1))) { goto B2709; }
$l81 = $l81 + $l71;
$l55 = (\is_int($v64 = $l55 + 1) ? $v64 : namespace\__add64($l55, 1));
$l76 = $l71;
goto B2707;
B2726:
if (((((int)(($l84 > $l73))) === 0))) { goto B2718; }
$l74 = $l84 - $l73;
if ((($l55 === 0))) { goto B2719; }
$l24 = ($l57 + $l65) & 0xFFFFFFFF;
$l18 = ($l58 + $l65) & 0xFFFFFFFF;
$l71 = namespace\__fdiv($l74, (namespace\__u64tof($l55)));
$l54 = $l63;
$l2 = $l60;
$l23 = $l68;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l72 === $l23))) { goto B2718; }
if ((($l56 === $l23))) { goto B2723; }
if (((namespace\__loadI328U($l24)))) { goto B2785; }
if ((!(($l23 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN)))) { goto B2722; }
if (((namespace\__loadI328U($l18)))) { goto B2785; }
$l76 = $l71;
if (((((int)(($l81 > (0.001)))) === 0))) { goto B2795; }
if ((!(($l23 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN)))) { goto B2721; }
$t709 = namespace\__loadF64($l54);
$l76 = $l74 * (namespace\__fdiv($t709, $l81));
B2795:
if ((!(($l23 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) { goto B2720; }
$t711 = namespace\__loadF64($l2);
namespace\__storeF64($l2, $l76 + $t711);
B2785:
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 16) & 0xFFFFFFFF;
$l54 = ($l54 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
B2725:
namespace\f48(928337649, 1603);
namespace\__trap();
B2724:
namespace\f48(928337649, 1608);
namespace\__trap();
B2723:
namespace\f48(928337649, 1690);
namespace\__trap();
B2722:
namespace\f48(928337649, 1694);
namespace\__trap();
B2721:
namespace\f48(928337649, 1705);
namespace\__trap();
B2720:
namespace\f48(928337649, 1718);
namespace\__trap();
B2719:
if ((($l53 === 0))) { goto B2837; }
$l24 = ($l57 + $l65) & 0xFFFFFFFF;
$l18 = ($l58 + $l65) & 0xFFFFFFFF;
$l80 = namespace\__fdiv($l74, (namespace\__u64tof($l53)));
$l2 = $l60;
$l23 = $l68;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l72 === $l23))) { goto B2718; }
if ((($l56 === $l23))) { goto B2836; }
if (((namespace\__loadI328U($l24)))) { goto B2851; }
if ((!(($l23 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN)))) { goto B2835; }
if ((((namespace\__loadI328U($l18)) !== 1))) { goto B2851; }
$l76 = (namespace\__loadF64($l2));
$l71 = $l80;
if (((((int)(($l83 > (0.001)))) === 0))) { goto B2863; }
$l73 = $l76;
$l71 = (namespace\__loadF64((($l18 + 8) & 0xFFFFFFFF)));
if ((($l76 > $l71))) { goto B2867; }
$l73 = $l76;
if ((($l71 != $l71))) { goto B2867; }
if ((($l76 == $l71))) { goto B2875; }
$l73 = $l71;
goto B2867;
B2875:
$l73 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l71))[1]) & (\unpack('q', \pack('e', $l76))[1]))))[1];
B2867:
$l71 = $l74 * (namespace\__fdiv($l73, $l83));
B2863:
namespace\__storeF64($l2, $l71 + $l76);
B2851:
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 16) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
B2837:
if (($l8)) { goto B2834; }
goto B2717;
B2836:
namespace\f48(928337649, 1732);
namespace\__trap();
B2835:
namespace\f48(928337649, 1737);
namespace\__trap();
B2834:
$l23 = (\is_int($v64 = $l62 - $l68) ? $v64 : namespace\__sub64($l62, $l68));
$l76 = namespace\__fdiv($l74, (namespace\__u64tof($l23)));
$l24 = $l60;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l23 === 0))) { goto B2718; }
$t728 = namespace\__loadF64($l24);
namespace\__storeF64($l24, $l76 + $t728);
$l23 = (\is_int($v64 = $l23 + -1) ? $v64 : namespace\__add64($l23, -1));
$l24 = ($l24 + 8) & 0xFFFFFFFF;
continue 1;
}
B2718:
if (((((int)(($l10 > $l77))) === 0))) { goto B2717; }
$l74 = $l10 - $l77;
if ((($l55 === 0))) { goto B2921; }
$l24 = ($l57 + $l65) & 0xFFFFFFFF;
$l18 = ($l58 + $l65) & 0xFFFFFFFF;
$l71 = namespace\__fdiv($l74, (namespace\__u64tof($l55)));
$l2 = $l63;
$l23 = $l68;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l72 === $l23))) { goto B2717; }
if ((($l56 === $l23))) { goto B2710; }
if (((namespace\__loadI328U($l24)))) { goto B2935; }
if ((!(($l23 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN)))) { goto B2711; }
if (((namespace\__loadI328U($l18)))) { goto B2935; }
$l76 = $l71;
if (((((int)(($l81 > (0.001)))) === 0))) { goto B2945; }
if ((!(($l23 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN)))) { goto B2712; }
$t740 = namespace\__loadF64($l2);
$l76 = $l74 * (namespace\__fdiv($t740, $l81));
B2945:
if ((!(($l23 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN)))) { goto B2713; }
$t742 = namespace\__loadF64($l2);
namespace\__storeF64($l2, $l76 + $t742);
B2935:
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 16) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
B2921:
if ((($l53 === 0))) { goto B2717; }
$l24 = ($l57 + $l65) & 0xFFFFFFFF;
$l18 = ($l58 + $l65) & 0xFFFFFFFF;
$l73 = namespace\__fdiv($l74, (namespace\__u64tof($l53)));
$l2 = $l63;
$l23 = $l68;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l72 === $l23))) { goto B2717; }
if ((($l56 === $l23))) { goto B2714; }
if (((namespace\__loadI328U($l24)))) { goto B2978; }
if ((!(($l23 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN)))) { goto B2715; }
if ((((namespace\__loadI328U($l18)) !== 1))) { goto B2978; }
$l76 = $l73;
if (((((int)(($l83 > (0.001)))) === 0))) { goto B2988; }
$l71 = (namespace\__loadF64($l60));
$l76 = (namespace\__loadF64((($l18 + 8) & 0xFFFFFFFF)));
if ((($l71 > $l76))) { goto B2991; }
if ((($l76 != $l76))) { goto B2991; }
if ((($l71 == $l76))) { goto B3000; }
$l71 = $l76;
goto B2991;
B3000:
$l71 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l76))[1]) & (\unpack('q', \pack('e', $l71))[1]))))[1];
B2991:
$l76 = $l74 * (namespace\__fdiv($l71, $l83));
B2988:
if ((!(($l23 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN)))) { goto B2716; }
$t758 = namespace\__loadF64($l2);
namespace\__storeF64($l2, $l76 + $t758);
B2978:
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 16) & 0xFFFFFFFF;
$l60 = ($l60 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
B2717:
if ((((namespace\__loadI328U($l59 + 1464)) === 2))) { continue 2; }
namespace\f508(($l19 + 80) & 0xFFFFFFFF, ($l59 + 1448) & 0xFFFFFFFF, $l6);
if ((((namespace\__loadI64($l19 + 80)) !== 1))) { goto B3028; }
$l23 = (namespace\__loadI64($l19 + 88));
goto B3027;
B3028:
F1620::run(($l19 + 64) & 0xFFFFFFFF, $l26, $l64);
if ((((namespace\__loadI64($l19 + 64)) !== 0))) { continue 2; }
F1621::run(($l19 + 48) & 0xFFFFFFFF, $l26, $l64, 1246992);
if ((((namespace\__loadI64($l19 + 48)) !== 1))) { continue 2; }
$l23 = (namespace\__loadI64($l19 + 56));
B3027:
$l76 = \unpack('e', \pack('q', $l23))[1];
$l76 = (((namespace\__loadI328U($l59 + 3037))) ? $l76 : ($l86 + $l76)) - $l11;
if (((((int)(($l76 >= (0.0)))) === 0))) { goto B3048; }
if ((($l76 != (0.0)))) { goto B3047; }
B3048:
$l76 = 0.0;
B3047:
if (((((int)(($l76 > ($l82 + (0.001))))) === 0))) { continue 2; }
$l71 = $l76 - $l82;
if ((($l55 === 0))) { goto B3066; }
$l24 = ($l57 + $l65) & 0xFFFFFFFF;
$l18 = ($l58 + $l65) & 0xFFFFFFFF;
$l74 = namespace\__fdiv($l71, (namespace\__u64tof($l55)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l72 === $l68))) { continue 3; }
if ((($l56 === $l68))) { goto B3062; }
if (((namespace\__loadI328U($l24)))) { goto B3078; }
if ((!(($l68 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN)))) { goto B3063; }
if (((namespace\__loadI328U($l18)))) { goto B3078; }
$l76 = $l74;
if (((((int)(($l81 > (0.001)))) === 0))) { goto B3088; }
if ((!(($l68 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN)))) { goto B3064; }
$t783 = namespace\__loadF64($l63);
$l76 = $l71 * (namespace\__fdiv($t783, $l81));
B3088:
if ((!(($l68 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN)))) { goto B3065; }
$t785 = namespace\__loadF64($l63);
namespace\__storeF64($l63, $l76 + $t785);
B3078:
$l68 = (\is_int($v64 = $l68 + 1) ? $v64 : namespace\__add64($l68, 1));
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 16) & 0xFFFFFFFF;
$l63 = ($l63 + 8) & 0xFFFFFFFF;
continue 1;
}
B3066:
if ((($l53 === 0))) { continue 2; }
$l74 = namespace\__fdiv($l71, (namespace\__u64tof($l53)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l56 = ((($l69 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN))) ? $l68 : $l69;
$l18 = ($l68 & 0xFFFFFFFF);
$l24 = ($l18 << (4 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l72 === $l68))) { continue 4; }
if ((($l56 === $l68))) { goto B3119; }
$l23 = (\is_int($v64 = $l68 + 1) ? $v64 : namespace\__add64($l68, 1));
if (((namespace\__loadI328U((($l57 + $l24) & 0xFFFFFFFF))))) { goto B3129; }
if ((!(($l68 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN)))) { goto B3128; }
$l2 = ($l58 + $l24) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l2)) === 1))) { goto B3120; }
B3129:
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l68 = $l23;
continue 1;
B3128:
break;
}
namespace\f48(928337649, 2025);
namespace\__trap();
B3120:
$l76 = (namespace\__loadF64($l2 + 8));
$l73 = $l74;
if (((((int)(($l83 > (0.001)))) === 0))) { goto B3116; }
$l73 = (namespace\__loadF64((($l4 + (($l18 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((($l73 > $l76))) { goto B3118; }
if ((($l76 != $l76))) { goto B3118; }
$l77 = $l76;
if ((($l73 != $l76))) { goto B3117; }
$l77 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l76))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1];
goto B3117;
B3119:
namespace\f48(928337649, 2020);
namespace\__trap();
B3118:
$l77 = $l73;
B3117:
$l73 = $l71 * (namespace\__fdiv($l77, $l83));
B3116:
$l76 = $l76 + $l73;
if ((((namespace\__loadI64($l15 + 16)) !== 0))) { goto B3175; }
namespace\__store24($l19 + 696, 0, $l70, $l58);
F947::run(($l19 + 696) & 0xFFFFFFFF, $l70, $l70, 1856675299);
$l58 = (namespace\__loadI32($l19 + 696));
$l68 = (namespace\__loadI64($l19 + 704));
namespace\__store24($l15, (namespace\__loadI64($l19 + 712)), $l68, $l58);
B3175:
$l24 = ($l58 + (($l18 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
namespace\__storeF64($l24 + 8, $l76);
namespace\__storeI64($l24, 1);
$l70 = (namespace\__loadI64($l15 + 8));
$l69 = (namespace\__loadI64($l14 + 8));
$l68 = $l23;
continue 1;
}
B3065:
namespace\f48(928337649, 2006);
namespace\__trap();
B3064:
namespace\f48(928337649, 1993);
namespace\__trap();
B3063:
namespace\f48(928337649, 1982);
namespace\__trap();
B3062:
namespace\f48(928337649, 1978);
namespace\__trap();
B2716:
namespace\f48(928337649, 1889);
namespace\__trap();
B2715:
namespace\f48(928337649, 1861);
namespace\__trap();
B2714:
namespace\f48(928337649, 1856);
namespace\__trap();
B2713:
namespace\f48(928337649, 1842);
namespace\__trap();
B2712:
namespace\f48(928337649, 1829);
namespace\__trap();
B2711:
namespace\f48(928337649, 1818);
namespace\__trap();
B2710:
namespace\f48(928337649, 1814);
namespace\__trap();
B2709:
$l76 = $l74;
$l80 = (namespace\__loadF64((($l54 + 8) & 0xFFFFFFFF)));
if ((($l74 > $l80))) { goto B3239; }
$l76 = $l74;
if ((($l80 != $l80))) { goto B3239; }
if ((($l74 == $l80))) { goto B3247; }
$l76 = $l80;
goto B3239;
B3247:
$l76 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l80))[1]) & (\unpack('q', \pack('e', $l74))[1]))))[1];
B3239:
$l53 = (\is_int($v64 = $l53 + 1) ? $v64 : namespace\__add64($l53, 1));
$l83 = $l83 + $l76;
goto B2707;
B2708:
$l76 = $l74;
B2707:
$l73 = $l73 + $l74;
$l77 = $l77 + $l71;
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
$l18 = ($l18 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l82 = $l82 + $l76;
continue 1;
}
B2537:
break;
}
namespace\f48(928337649, 1532);
namespace\__trap();
B2362:
namespace\f48(928337649, 1528);
namespace\__trap();
B2361:
namespace\f45(928337649, 1511);
namespace\__trap();
B2360:
namespace\f45(928337649, 1439);
namespace\__trap();
B2359:
namespace\f48(928337649, 1383);
namespace\__trap();
B2358:
namespace\f45(928337649, 1387);
namespace\__trap();
B2357:
namespace\f45(928337649, 1388);
namespace\__trap();
B2356:
namespace\f48(928337649, 1365);
namespace\__trap();
B2355:
namespace\f45(928337649, 1369);
namespace\__trap();
B2354:
namespace\f45(928337649, 1370);
namespace\__trap();
B2353:
namespace\f45(928337649, 1345);
namespace\__trap();
B2326:
$t811 = namespace\__loadI6416U($l18 + 20);
$l23 = (namespace\__loadI6432U($l18 + 4));
$l68 = (\is_int($v64 = $t811 + $l23) ? $v64 : namespace\__add64($t811, $l23));
$l68 = ((($l68 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN))) ? $l68 : $l36;
$l61 = (\is_int($v64 = $l61 + 1) ? $v64 : namespace\__add64($l61, 1));
$l24 = ((namespace\__loadI32($l0 + 256)) + ((($l24 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t815 = (namespace\__loadI328U((($l24 + 1464) & 0xFFFFFFFF)));
if ($t815 === 0) { goto B3313; } elseif ($t815 === 1) { continue 1; } elseif ($t815 === 2) { goto B3314; } else { continue 1; }
B3314:
$l74 = (namespace\__loadF64((($l24 + 1456) & 0xFFFFFFFF)));
if ((($l74 > (0.0)))) { goto B3312; }
continue 1;
B3313:
F1620::run(($l19 + 128) & 0xFFFFFFFF, $l26, $l2);
if ((((namespace\__loadI64($l19 + 128)) !== 1))) { continue 1; }
$l74 = (namespace\__loadF64($l19 + 136));
B3312:
if (($l58)) { goto B3336; }
$l72 = ((($l23 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN))) ? $l68 : $l23;
$l70 = (namespace\__loadI64($l14 + 8));
$l56 = ((($l23 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN))) ? $l70 : $l23;
$l54 = (namespace\__loadI32($l14));
$l53 = 0;
$l71 = 0.0;
$l68 = $l23;
$l76 = 0.0;
goto B3335;
B3336:
$l56 = (\is_int($v64 = $l68 - $l23) ? $v64 : namespace\__sub64($l68, $l23));
if (((($l68 ^ \PHP_INT_MIN) < ($l56 ^ \PHP_INT_MIN)))) { goto B3334; }
if ((($l56 === 0))) { continue 1; }
$l72 = ((($l23 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN))) ? $l68 : $l23;
$l76 = namespace\__fdiv($l74, (namespace\__u64tof($l56)));
$l54 = (namespace\__loadI32($l15));
$l2 = (namespace\__loadI32($l14));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l53 = (namespace\__loadI64($l14 + 8));
$l56 = ((($l53 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN))) ? $l23 : $l53;
$l18 = ($l23 & 0xFFFFFFFF);
$l24 = ($l18 << (4 & 31)) & 0xFFFFFFFF;
$l70 = (namespace\__loadI64($l15 + 8));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l72 === $l23))) { continue 3; }
if ((($l56 === $l23))) { goto B2323; }
$l68 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
if (((namespace\__loadI328U((($l2 + $l24) & 0xFFFFFFFF))))) { goto B3379; }
if ((!(($l23 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN)))) { goto B2322; }
if ((((namespace\__loadI328U((($l54 + $l24) & 0xFFFFFFFF))) === 0))) { goto B3378; }
B3379:
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l23 = $l68;
continue 1;
B3378:
break;
}
if ((((namespace\__loadI64($l14 + 16)) !== 0))) { goto B3396; }
namespace\__store24($l19 + 696, 0, $l53, $l2);
F947::run(($l19 + 696) & 0xFFFFFFFF, $l53, $l53, 1856675299);
$l2 = (namespace\__loadI32($l19 + 696));
$l23 = (namespace\__loadI64($l19 + 704));
namespace\__store24($l14, (namespace\__loadI64($l19 + 712)), $l23, $l2);
B3396:
$l24 = ($l2 + (($l18 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
namespace\__storeF64($l24 + 8, $l76);
namespace\__storeI64($l24, 1);
$l23 = $l68;
continue 1;
}
B3335:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l18 = ($l68 & 0xFFFFFFFF);
$l24 = ($l54 + (($l18 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l72 === $l68))) { goto B3422; }
if ((($l56 === $l68))) { goto B2321; }
if ((((namespace\__loadI328U($l24)) !== 1))) { goto B3433; }
$l68 = (\is_int($v64 = $l68 + 1) ? $v64 : namespace\__add64($l68, 1));
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$t846 = namespace\__loadF64((($l24 + 8) & 0xFFFFFFFF));
$l76 = $l76 + $t846;
$l24 = ($l24 + 16) & 0xFFFFFFFF;
continue 1;
B3433:
break;
}
if ((!(($l68 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN)))) { goto B3446; }
$l68 = (\is_int($v64 = $l68 + 1) ? $v64 : namespace\__add64($l68, 1));
$l53 = (\is_int($v64 = $l53 + 1) ? $v64 : namespace\__add64($l53, 1));
$t848 = namespace\__loadF64((($l22 + (($l18 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l71 = $l71 + $t848;
continue 1;
B3446:
break;
}
namespace\f48(928337649, 1207);
namespace\__trap();
B3422:
if (((((int)(($l74 > ($l76 + (0.001))))) === 0))) { continue 1; }
if ((($l53 === 0))) { continue 1; }
$l73 = $l74 - $l76;
$l74 = namespace\__fdiv($l73, (namespace\__u64tof($l53)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l56 = ((($l70 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN))) ? $l23 : $l70;
$l24 = ($l23 & 0xFFFFFFFF);
$l18 = ($l24 + 4294967295) & 0xFFFFFFFF;
$l24 = ($l54 + (($l24 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l68 = $l23;
if ((($l72 === $l68))) { continue 3; }
if ((($l56 === $l68))) { goto B2320; }
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l23 = (\is_int($v64 = $l68 + 1) ? $v64 : namespace\__add64($l68, 1));
$l2 = (namespace\__loadI328U($l24));
$l24 = ($l24 + 16) & 0xFFFFFFFF;
if (($l2)) { continue 1; }
break;
}
$l76 = $l74;
if (((((int)(($l71 > (0.001)))) === 0))) { goto B3489; }
if ((!(($l68 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN)))) { goto B2319; }
$t857 = namespace\__loadF64((($l22 + (($l18 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l76 = $l73 * (namespace\__fdiv($t857, $l71));
B3489:
if ((((namespace\__loadI64($l14 + 16)) !== 0))) { goto B3497; }
namespace\__store24($l19 + 696, 0, $l70, $l54);
F947::run(($l19 + 696) & 0xFFFFFFFF, $l70, $l70, 1856675299);
$l54 = (namespace\__loadI32($l19 + 696));
$l68 = (namespace\__loadI64($l19 + 704));
namespace\__store24($l14, (namespace\__loadI64($l19 + 712)), $l68, $l54);
B3497:
$l24 = ($l54 + (($l18 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
namespace\__storeF64($l24 + 8, $l76);
namespace\__storeI64($l24, 1);
$l70 = (namespace\__loadI64($l14 + 8));
continue 1;
}
B3334:
break;
}
namespace\f45(928337649, 1144);
namespace\__trap();
B2323:
namespace\f48(928337649, 1161);
namespace\__trap();
B2322:
namespace\f48(928337649, 1165);
namespace\__trap();
B2321:
namespace\f48(928337649, 1189);
namespace\__trap();
B2320:
namespace\f48(928337649, 1229);
namespace\__trap();
B2319:
namespace\f48(928337649, 1240);
namespace\__trap();
B2259:
$l24 = ($l54 + (namespace\__mul32((($l23 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
namespace\__storeI3216($l24 + 20, $l64);
namespace\__storeI64($l24 + 22, (namespace\__loadI64($l19 + 504)));
namespace\__storeI64($l24 + 30, (namespace\__loadI64($l19 + 512)));
namespace\__storeI64($l24 + 38, (namespace\__loadI64($l19 + 520)));
namespace\__storeI3216($l24 + 46, (namespace\__loadI3216U($l19 + 528)));
namespace\__storeI32($l24 + 16, $l57);
namespace\__storeI64($l24, $l59 | ($l63 << (32 & 63)));
namespace\__storeI64($l24 + 8, $l58 | ($l60 << (32 & 63)));
$l2 = ($l2 + 48) & 0xFFFFFFFF;
$l23 = $l68;
continue 1;
}
B2248:
if ((((namespace\__loadI64($l19 + 664)) === 0))) { goto B2246; }
B2247:
namespace\f85((namespace\__loadI6432U($l19 + 648)));
B2246:
$__bloodpdfEngineG0 = ($l19 + 4016) & 0xFFFFFFFF;
}
}
