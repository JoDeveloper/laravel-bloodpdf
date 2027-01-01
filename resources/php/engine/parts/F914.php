<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F914 {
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
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 1.0E-6;
if ((($l1 < (1.0E-6)))) { goto B24; }
if ((($l1 != $l1))) { goto B24; }
$l3 = $l1;
if ((($l1 != (1.0E-6)))) { goto B24; }
$l3 = 1.0E-6;
B24:
$l4 = (namespace\__loadI64($l0 + 8));
$l5 = 0;
$l6 = 0;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = $l7;
$l9 = $l5;
if ((($l9 === $l4))) { goto B39; }
$l10 = 1;
$l11 = (namespace\__loadI32($l0));
$l12 = namespace\__mul32((($l9 & 0xFFFFFFFF)), 40);
$l13 = ($l11 + $l12) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l13 + 38)))) { goto B47; }
$l10 = ((int)(((namespace\__loadI328U($l13 + 36)) !== 0))) | $l6;
B47:
$l5 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l6 = $l10;
$l7 = $l8;
if (((namespace\__loadI328U($l13 + 37)))) { continue 1; }
$l1 = namespace\__fdiv((namespace\__loadF64($l13 + 8)), $l3);
$l14 = (namespace\__loadF64($l13));
$l15 = (namespace\__loadI64($l0 + 16));
if ((($l15 !== 0))) { goto B68; }
$l15 = (namespace\__loadI64($l0 + 8));
namespace\__store24($l2 + 248, 0, $l15, $l11);
F1671::run(($l2 + 248) & 0xFFFFFFFF, $l15, $l15, 2212467323);
$l11 = (namespace\__loadI32($l2 + 248));
$l7 = (namespace\__loadI64($l2 + 256));
$l15 = (namespace\__loadI64($l2 + 264));
namespace\__store24($l0, $l15, $l7, $l11);
B68:
$l1 = $l14 + $l1;
namespace\__storeI64((((($l11 + $l12) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF), 0);
if ((($l9 === 0))) { goto B93; }
$t20 = namespace\__loadI64($l0 + 8);
if ((!(($l8 ^ \PHP_INT_MIN) < ($t20 ^ \PHP_INT_MIN)))) { goto B97; }
$l14 = (namespace\__loadF64((($l11 + (namespace\__mul32((($l8 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF)));
if ((($l1 > $l14))) { goto B93; }
if ((($l14 != $l14))) { goto B93; }
if ((($l1 == $l14))) { goto B96; }
$l1 = $l14;
goto B93;
B97:
namespace\f48(1106233661, 68);
namespace\__trap();
B96:
$l1 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) & (\unpack('q', \pack('e', $l1))[1]))))[1];
B93:
if ((($l15 !== 0))) { goto B117; }
$l15 = (namespace\__loadI64($l0 + 8));
namespace\__store24($l2 + 248, 0, $l15, $l11);
F1671::run(($l2 + 248) & 0xFFFFFFFF, $l15, $l15, 2212467323);
$l11 = (namespace\__loadI32($l2 + 248));
$l7 = (namespace\__loadI64($l2 + 256));
$l15 = (namespace\__loadI64($l2 + 264));
namespace\__store24($l0, $l15, $l7, $l11);
B117:
namespace\__storeF64((($l11 + $l12) & 0xFFFFFFFF), $l1);
$l6 = $l10;
$l7 = $l9;
if ((!namespace\__ltu64(((\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1))), $l9))) { continue 1; }
$l12 = namespace\__mul32((($l8 & 0xFFFFFFFF)), 40);
$t32 = namespace\__loadF64((($l11 + $l12) & 0xFFFFFFFF));
$l7 = (\is_int($v64 = $l9 - $l8) ? $v64 : namespace\__sub64($l9, $l8));
$l14 = namespace\__fdiv(($l1 - $t32), (namespace\__u64tof($l7)));
$l13 = ($l12 + 77) & 0xFFFFFFFF;
$l16 = (namespace\__loadI64($l0 + 8));
$l8 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 !== $l8))) { goto B153; }
$l6 = $l10;
$l7 = $l9;
continue 2;
B153:
$t35 = namespace\__loadF64((($l11 + $l12) & 0xFFFFFFFF));
$l1 = ($l14 * (namespace\__u64tof($l8))) + $t35;
if ((($l15 !== 0))) { goto B162; }
namespace\__store24($l2 + 248, 0, $l16, $l11);
F1671::run(($l2 + 248) & 0xFFFFFFFF, $l16, $l16, 2212467323);
$l11 = (namespace\__loadI32($l2 + 248));
$l16 = (namespace\__loadI64($l2 + 256));
$l15 = (namespace\__loadI64($l2 + 264));
namespace\__store24($l0, $l15, $l16, $l11);
B162:
$l6 = ($l11 + $l13) & 0xFFFFFFFF;
namespace\__storeI328($l6, 0);
namespace\__storeF64((($l6 + 4294967259) & 0xFFFFFFFF), $l1);
$l13 = ($l13 + 40) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
break;
}
B39:
$l7 = (namespace\__loadI64($l0 + 8));
if (((($l6 & ((int)(((1 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))))) !== 1))) { goto B191; }
namespace\f78($l2, 0, 0, 0, 40, $l7 << (2 & 63), 0, 2212467323);
namespace\__storeI64($l2 + 232, 0);
namespace\__storeI32($l2 + 228, 0);
namespace\__storeI64($l2 + 240, (namespace\__loadI64($l2 + 16)));
namespace\__storeI6432($l2 + 224, (namespace\__loadI64($l2)));
$l17 = (namespace\__loadI32($l0));
$l11 = (namespace\__loadI32($l17 + 32));
$l1 = (namespace\__loadF64($l17));
$l13 = (namespace\f74(($l2 + 224) & 0xFFFFFFFF, 40, 2212467323));
namespace\__storeI64($l13 + 8, 0);
namespace\__storeF64($l13, $l1);
namespace\__storeI64($l13 + 16, 0);
namespace\__storeI64($l13 + 24, 0);
namespace\__storeI328($l13 + 38, 0);
namespace\__storeI3216($l13 + 36, 0);
namespace\__storeI32($l13 + 32, $l11);
namespace\__storeI64($l2 + 216, 4606912202822375178);
namespace\__storeI64($l2 + 208, 4606461842859638129);
namespace\__storeI64($l2 + 200, 4605831338911806259);
namespace\__storeI64($l2 + 192, 4604930618986332160);
namespace\__storeI64($l2 + 184, 4603939827068310651);
namespace\__storeI64($l2 + 176, 4602858963157741732);
namespace\__storeI64($l2 + 168, 4601237667291888353);
namespace\__storeI64($l2 + 160, 4599436227440940155);
namespace\__storeI64($l2 + 152, 4597094355634707497);
namespace\__storeI64($l2 + 144, 4594212051873190380);
namespace\__storeI64($l2 + 136, 4590429028186199163);
namespace\__storeI64($l2 + 128, 4585925428558828667);
namespace\__storeI64($l2 + 120, 4579800533065604792);
$l12 = ((($l2 + 80) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l10 = ((($l2 + 40) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l15 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === $l7))) { goto B238; }
$l11 = ($l17 + (namespace\__mul32((($l15 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l2 + 80) & 0xFFFFFFFF, $l11, 40);
$l13 = (namespace\__loadI328U($l2 + 118));
$l6 = (namespace\__loadI328U($l2 + 116));
if ((($l6 === 0))) { goto B247; }
if (((($l13 & 1) === 0))) { goto B246; }
B247:
$l18 = (namespace\__loadF64($l2 + 80));
if (((($l13 & 1) === 0))) { goto B236; }
$l19 = (namespace\__loadI32($l2 + 112));
namespace\__storeI32($l2 + 28, $l19);
$l13 = (namespace\__loadI32((($l11 + 4294967288) & 0xFFFFFFFF)));
namespace\__storeI32($l2 + 32, $l13);
$l20 = (namespace\__loadF64((($l11 + 4294967256) & 0xFFFFFFFF)));
$l14 = $l18 - $l20;
if (((((int)(($l14 > (1.0E-6)))) === 0))) { goto B236; }
$t59 = namespace\__loadF64($l2 + 96);
$t60 = namespace\__loadF64($l2 + 104);
$l1 = namespace\__fdiv((($t59 + (namespace\__fdiv($t60, $l3))) - $l20), $l14);
if (((((int)(($l1 <= (0.0001)))) === 0))) { goto B245; }
$l1 = $l20 + ($l14 * (0.0001));
goto B237;
B246:
namespace\__copy($__bloodpdfEngineM, ($l2 + 40) & 0xFFFFFFFF, ($l11 + 4294967256) & 0xFFFFFFFF, 40);
$l18 = (namespace\__loadF64($l2 + 80));
$l14 = (namespace\__loadF64($l2 + 40));
if (((((int)(($l18 > ($l14 + (1.0E-6))))) === 0))) { goto B236; }
$l20 = $l18 - $l14;
$l8 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 16))) { goto B236; }
$l1 = (namespace\__u64tof($l8)) * (0.0625);
F1672::run(($l2 + 36) & 0xFFFFFFFF, $l10, $l12, $l1, $l6);
$l11 = (namespace\__loadI32($l2 + 36));
$l13 = (namespace\f74(($l2 + 224) & 0xFFFFFFFF, 40, 2212467323));
namespace\__storeI64($l13 + 8, 0);
namespace\__storeF64($l13, $l14 + ($l1 * $l20));
namespace\__storeI64($l13 + 16, 0);
namespace\__storeI64($l13 + 24, 0);
namespace\__storeI32($l13 + 36, 0);
namespace\__storeI32($l13 + 32, $l11);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B245:
if (((((int)(($l1 >= (0.9999)))) === 0))) { goto B307; }
$l1 = $l18 + ($l14 * (-0.0001));
$l19 = $l13;
goto B237;
B307:
if (((((int)(((\abs(($l1 + (-0.5)))) > (0.001)))) === 0))) { goto B236; }
$t70 = F1673::run($l1);
$l21 = namespace\__fdiv((-1.0), $t70);
$l11 = ($l2 + 120) & 0xFFFFFFFF;
$l8 = 13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B236; }
$l1 = (namespace\__loadF64($l11));
$t73 = F1673::run($l1);
$t75 = namespace\f372((F1674::run($l21 * $t73)), 0.0, 1.0);
F1672::run(($l2 + 24) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF, ($l2 + 28) & 0xFFFFFFFF, $t75, $l6);
$l19 = (namespace\__loadI32($l2 + 24));
$l13 = (namespace\f74(($l2 + 224) & 0xFFFFFFFF, 40, 2212467323));
namespace\__storeI64($l13 + 8, 0);
namespace\__storeF64($l13, $l20 + ($l14 * $l1));
namespace\__storeI64($l13 + 16, 0);
namespace\__storeI64($l13 + 24, 0);
namespace\__storeI32($l13 + 36, 0);
namespace\__storeI32($l13 + 32, $l19);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l11 = ($l11 + 8) & 0xFFFFFFFF;
continue 1;
}
B238:
if ((((namespace\__loadI64($l0 + 16)) === 0))) { goto B345; }
namespace\f85($l17);
B345:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l2 + 240)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l2 + 232)));
namespace\__storeI64($l0, (namespace\__loadI64($l2 + 224)));
goto B191;
B237:
$l13 = (namespace\f74(($l2 + 224) & 0xFFFFFFFF, 40, 2212467323));
namespace\__storeI64($l13 + 8, 0);
namespace\__storeF64($l13, $l1);
namespace\__storeI64($l13 + 16, 0);
namespace\__storeI64($l13 + 24, 0);
namespace\__storeI328($l13 + 38, 0);
namespace\__storeI3216($l13 + 36, 0);
namespace\__storeI32($l13 + 32, $l19);
B236:
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
$l11 = (namespace\__loadI32($l2 + 112));
$l13 = (namespace\f74(($l2 + 224) & 0xFFFFFFFF, 40, 2212467323));
namespace\__storeI64($l13 + 8, 0);
namespace\__storeF64($l13, $l18);
namespace\__storeI64($l13 + 16, 0);
namespace\__storeI64($l13 + 24, 0);
namespace\__storeI328($l13 + 38, 0);
namespace\__storeI3216($l13 + 36, 0);
namespace\__storeI32($l13 + 32, $l11);
continue 1;
}
B191:
$__bloodpdfEngineG0 = ($l2 + 272) & 0xFFFFFFFF;
}
}
