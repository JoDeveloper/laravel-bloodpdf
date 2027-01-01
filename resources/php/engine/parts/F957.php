<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F957 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l8 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = 0;
if ((($l2 === 0))) { goto B20; }
$l9 = ((namespace\f272($l2, 8, 2815587653)) & 0xFFFFFFFF);
if ((($l5 <= (0.001)))) { goto B20; }
namespace\f78($l8, 0, 0, 0, 8, $l2, 0, 2815587653);
namespace\__storeI64($l8 + 32, 0);
namespace\__storeI32($l8 + 28, 0);
namespace\__storeI64($l8 + 40, (namespace\__loadI64($l8 + 16)));
namespace\__storeI6432($l8 + 24, (namespace\__loadI64($l8)));
$l10 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B35; }
$t6 = namespace\__loadF64($l1);
F949::run(($l8 + 24) & 0xFFFFFFFF, $t6);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
B35:
if (((($l6 & 255) !== 1))) { goto B55; }
if ((($l7 > (0.001)))) { goto B54; }
B55:
$l11 = (namespace\__loadI32($l8 + 24));
$l12 = (namespace\__loadI64($l8 + 32));
goto B53;
B54:
$l13 = (namespace\f272($l2, 8, 2815587653));
$l14 = ($l13 & 0xFFFFFFFF);
$l10 = 0;
$l11 = (namespace\__loadI32($l8 + 24));
$l12 = (namespace\__loadI64($l8 + 32));
$l15 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l16 = ($l10 & 0xFFFFFFFF);
$l1 = ($l3 + ((($l16 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l17 = ($l11 + (($l16 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === $l10))) { goto B81; }
if ((($l4 === $l10))) { goto B50; }
if (((namespace\__loadI328U((($l1 + 17) & 0xFFFFFFFF))))) { goto B89; }
if ((((namespace\__loadI328U($l1)) !== 1))) { goto B89; }
$l18 = (namespace\__loadF64((($l1 + 8) & 0xFFFFFFFF)));
if (((((int)(($l18 > (0.0)))) === 0))) { goto B89; }
if ((!(($l10 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B51; }
$t23 = namespace\__loadF64($l17);
$l18 = ($l7 * (namespace\__fdiv($l18, (100.0)))) - $t23;
if ((($l18 > (0.001)))) { goto B88; }
B89:
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$l17 = ($l17 + 8) & 0xFFFFFFFF;
$l16 = ($l16 + 1) & 0xFFFFFFFF;
continue 1;
B88:
break;
}
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
namespace\__storeF64((($l14 + (($l16 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l18);
$l15 = $l15 + $l18;
continue 1;
B81:
break;
}
if (((((int)(($l15 > (0.001)))) === 0))) { goto B122; }
$l18 = $l15;
if ((($l15 < $l5))) { goto B126; }
$l18 = $l15;
if ((($l5 != $l5))) { goto B126; }
$l18 = $l5;
if ((($l15 != $l5))) { goto B126; }
$l18 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) | (\unpack('q', \pack('e', $l15))[1]))))[1];
B126:
$l10 = 0;
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === $l10))) { goto B139; }
$l7 = (namespace\__loadF64((($l14 + $l1) & 0xFFFFFFFF)));
if (((((int)(($l7 > (0.001)))) === 0))) { goto B144; }
$l17 = ($l9 + $l1) & 0xFFFFFFFF;
$l7 = $l18 * (namespace\__fdiv($l7, $l15));
$t32 = namespace\__loadF64($l17);
namespace\__storeF64($l17, $l7 + $t32);
if ((!(($l10 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B52; }
$l17 = ($l11 + $l1) & 0xFFFFFFFF;
$t34 = namespace\__loadF64($l17);
namespace\__storeF64($l17, $l7 + $t34);
B144:
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
B139:
namespace\f85($l13 & 4294967295);
$l5 = $l5 - $l18;
if (((((int)(($l5 <= (0.001)))) === 0))) { goto B53; }
if (((((int)(((namespace\__loadI64($l8 + 40)) === 0))) === 0))) { goto B47; }
goto B20;
B122:
namespace\f85($l13 & 4294967295);
B53:
$l15 = 0.0;
$l13 = 0;
$l19 = (int)((($l6 & 255) === 0));
$l20 = 0;
$l21 = 0;
$l18 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l22 = ((($l12 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? $l13 : $l12;
$l16 = ($l13 & 0xFFFFFFFF);
$l14 = ($l3 + ((($l16 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l17 = ($l11 + (($l16 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l23 = $l16;
$l1 = $l14;
$l10 = $l13;
if ((($l2 === $l10))) { goto B190; }
if ((($l4 === $l10))) { goto B181; }
if ((((namespace\__loadI328U((($l1 + 17) & 0xFFFFFFFF))) !== 1))) { goto B200; }
if ((($l22 === $l10))) { goto B182; }
$l13 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l14 = ($l1 + 24) & 0xFFFFFFFF;
$l16 = ($l23 + 1) & 0xFFFFFFFF;
$l7 = (namespace\__loadF64($l17));
$l17 = ($l17 + 8) & 0xFFFFFFFF;
if ((($l7 <= (0.001)))) { continue 1; }
B200:
break;
}
$l13 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l17 = 0;
if (((namespace\__loadI328U($l1 + 16)))) { goto B219; }
$l17 = ((int)(((namespace\__loadI328U($l1)) === 0))) | $l19;
B219:
if ((!(($l10 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B183; }
$l7 = (namespace\__loadF64((($l11 + (($l23 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if (((((int)(($l7 > (0.001)))) === 0))) { goto B228; }
$l18 = ($l17) ? ($l18 + $l7) : $l18;
$l15 = $l15 + $l7;
continue 1;
B228:
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : namespace\__add64($l20, 1));
$l21 = (\is_int($v64 = $l21 + $l17) ? $v64 : namespace\__add64($l21, $l17));
continue 1;
B190:
break;
}
if (((((int)(($l18 > (0.001)))) === 0))) { goto B49; }
$l13 = 0;
$l16 = $l6 & 255;
$l22 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l17 = ($l13 & 0xFFFFFFFF);
$l1 = ($l3 + ((($l17 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l17 = ($l11 + (($l17 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l10 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === $l10))) { goto B261; }
if ((($l4 === $l10))) { goto B260; }
if ((((namespace\__loadI328U((($l1 + 17) & 0xFFFFFFFF))) !== 1))) { goto B269; }
if ((!(($l10 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B259; }
if ((((namespace\__loadF64($l17)) <= (0.001)))) { goto B268; }
B269:
if (((namespace\__loadI328U((($l1 + 16) & 0xFFFFFFFF))))) { goto B268; }
if ((($l16 === 0))) { goto B282; }
if (((namespace\__loadI328U($l1)) & 255)) { goto B268; }
B282:
if ((!(($l10 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B258; }
if ((((namespace\__loadF64($l17)) > (0.001)))) { goto B254; }
B268:
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$l17 = ($l17 + 8) & 0xFFFFFFFF;
continue 1;
}
B261:
$l10 = 0;
$l23 = $l6 & 255;
$l15 = (F662::run($l5));
$l5 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l16 = ($l10 & 0xFFFFFFFF);
$l1 = ($l3 + ((($l16 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l17 = ($l11 + (($l16 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === $l10))) { goto B48; }
if ((($l4 === $l10))) { goto B255; }
$l14 = (namespace\__loadI328U((($l1 + 17) & 0xFFFFFFFF)));
if ((($l14 !== 1))) { goto B319; }
if ((!(($l10 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B257; }
if ((((namespace\__loadF64($l17)) <= (0.001)))) { goto B318; }
B319:
if (((namespace\__loadI328U((($l1 + 16) & 0xFFFFFFFF))))) { goto B318; }
if ((($l23 === 0))) { goto B333; }
if (((namespace\__loadI328U($l1)) & 255)) { goto B318; }
B333:
if ((!(($l10 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B256; }
$l7 = (namespace\__loadF64($l17));
if ((($l7 > (0.001)))) { goto B317; }
B318:
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$l17 = ($l17 + 8) & 0xFFFFFFFF;
$l16 = ($l16 + 1) & 0xFFFFFFFF;
continue 1;
B317:
break;
}
if ((($l10 !== $l22))) { goto B356; }
$l7 = 0.0;
if (((((int)(($l5 >= (0.0)))) === 0))) { goto B355; }
if ((($l5 == (0.0)))) { goto B355; }
$l7 = $l5;
goto B355;
B356:
$l7 = (F662::run($l15 * (namespace\__fdiv($l7, $l18))));
$l5 = $l5 - $l7;
B355:
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
if (($l14)) { continue 1; }
$l1 = ($l9 + (($l16 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t88 = namespace\__loadF64($l1);
namespace\__storeF64($l1, $l7 + $t88);
continue 1;
}
B260:
namespace\f48(1407793826, 253);
namespace\__trap();
B259:
namespace\f48(1407793826, 258);
namespace\__trap();
B258:
namespace\f48(1407793826, 283);
namespace\__trap();
B257:
namespace\f48(1407793826, 308);
namespace\__trap();
B256:
namespace\f48(1407793826, 333);
namespace\__trap();
B255:
namespace\f48(1407793826, 303);
namespace\__trap();
B254:
$l13 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l22 = $l10;
continue 1;
}
B183:
namespace\f48(1407793826, 202);
namespace\__trap();
B182:
namespace\f48(1407793826, 180);
namespace\__trap();
B181:
namespace\f48(1407793826, 175);
namespace\__trap();
B52:
namespace\f48(1407793826, 140);
namespace\__trap();
B51:
namespace\f48(1407793826, 78);
namespace\__trap();
B50:
namespace\f48(1407793826, 53);
namespace\__trap();
B49:
if ((($l21 === 0))) { goto B425; }
$l7 = namespace\__fdiv($l5, (namespace\__u64tof($l21)));
$l10 = 0;
$l1 = 0;
$l17 = $l6 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === $l10))) { goto B435; }
if ((($l4 !== $l10))) { goto B434; }
namespace\f48(1407793826, 396);
namespace\__trap();
B435:
if (((((int)(((namespace\__loadI64($l8 + 40)) === 0))) === 0))) { goto B47; }
goto B20;
B434:
if (((namespace\__loadI328U((($l3 + 17) & 0xFFFFFFFF))))) { goto B448; }
if (((namespace\__loadI328U((($l3 + 16) & 0xFFFFFFFF))))) { goto B448; }
if ((($l17 === 0))) { goto B455; }
if (((namespace\__loadI328U($l3)) & 255)) { goto B448; }
B455:
if ((!(($l10 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B424; }
if (((((int)(((namespace\__loadF64((($l11 + $l1) & 0xFFFFFFFF))) <= (0.001)))) === 0))) { goto B448; }
$l16 = ($l9 + $l1) & 0xFFFFFFFF;
$t104 = namespace\__loadF64($l16);
namespace\__storeF64($l16, $l7 + $t104);
B448:
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l3 = ($l3 + 24) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
B425:
if (((((int)(($l15 > (0.001)))) === 0))) { goto B477; }
$l1 = ($l3 + 17) & 0xFFFFFFFF;
$l10 = 0;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === $l10))) { goto B486; }
if ((($l4 !== $l10))) { goto B485; }
namespace\f48(1407793826, 448);
namespace\__trap();
B486:
if (((((int)(((namespace\__loadI64($l8 + 40)) === 0))) === 0))) { goto B47; }
goto B20;
B485:
if (((namespace\__loadI328U($l1)))) { goto B499; }
if ((!(($l10 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B423; }
$l7 = (namespace\__loadF64((($l11 + $l17) & 0xFFFFFFFF)));
if (((((int)(($l7 > (0.001)))) === 0))) { goto B499; }
$l3 = ($l9 + $l17) & 0xFFFFFFFF;
$t115 = namespace\__loadF64($l3);
namespace\__storeF64($l3, ($l5 * (namespace\__fdiv($l7, $l15))) + $t115);
B499:
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$l17 = ($l17 + 8) & 0xFFFFFFFF;
continue 1;
}
B477:
if ((($l20 === 0))) { goto B421; }
$l1 = ($l3 + 17) & 0xFFFFFFFF;
$l7 = namespace\__fdiv($l5, (namespace\__u64tof($l20)));
$l10 = 0;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === $l10))) { goto B528; }
if ((($l4 !== $l10))) { goto B527; }
namespace\f48(1407793826, 494);
namespace\__trap();
B528:
if (((((int)(((namespace\__loadI64($l8 + 40)) === 0))) === 0))) { goto B47; }
goto B20;
B527:
if (((namespace\__loadI328U($l1)))) { goto B541; }
if ((!(($l10 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B422; }
if (((((int)(((namespace\__loadF64((($l11 + $l17) & 0xFFFFFFFF))) <= (0.001)))) === 0))) { goto B541; }
$l3 = ($l9 + $l17) & 0xFFFFFFFF;
$t126 = namespace\__loadF64($l3);
namespace\__storeF64($l3, $l7 + $t126);
B541:
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$l17 = ($l17 + 8) & 0xFFFFFFFF;
continue 1;
}
B424:
namespace\f48(1407793826, 421);
namespace\__trap();
B423:
namespace\f48(1407793826, 456);
namespace\__trap();
B422:
namespace\f48(1407793826, 499);
namespace\__trap();
B421:
if (((((int)(((namespace\__loadI64($l8 + 40)) === 0))) === 0))) { goto B47; }
goto B20;
B48:
if ((((namespace\__loadI64($l8 + 40)) === 0))) { goto B20; }
B47:
namespace\f85($l11);
B20:
namespace\__store24($l0, $l2, $l2, $l9);
$__bloodpdfEngineG0 = ($l8 + 48) & 0xFFFFFFFF;
}
}
