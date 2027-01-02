<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F119 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (namespace\__loadI64($l0 + 224));
$l4 = 0;
$l5 = (namespace\__loadI64($l1 + 152));
$l6 = ((($l5 ^ \PHP_INT_MIN) < (65535 ^ \PHP_INT_MIN))) ? $l5 : 65535;
$l7 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B19; }
$t4 = namespace\__loadI3216U((((namespace\__loadI32($l1 + 144)) + $l4) & 0xFFFFFFFF));
F1227::run($l0, $t4);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l4 = ($l4 + 2) & 0xFFFFFFFF;
continue 1;
}
B19:
$l8 = ($l6 & 0xFFFFFFFF);
$l9 = ($l3 & 0xFFFFFFFF);
$l4 = 4294967295;
if ((($l5 === 0))) { goto B35; }
$l5 = (namespace\__loadI64((($l1 + 176) & 0xFFFFFFFF)));
if ((($l5 === 0))) { goto B35; }
$l3 = (namespace\__loadI64($l0 + 232));
$l7 = 0;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l7))) { goto B46; }
$l10 = 0.0;
if ((!(($l7 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B52; }
$l10 = namespace\__f32((namespace\__loadF64((((namespace\__loadI32($l1 + 168)) + $l4) & 0xFFFFFFFF))));
B52:
F1228::run($l0, $l10);
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l4 = ($l4 + 8) & 0xFFFFFFFF;
continue 1;
}
B46:
$l4 = ($l3 & 0xFFFFFFFF);
B35:
$t13 = namespace\__loadF64($l1 + 240);
$t14 = namespace\__loadF64($l1 + 248);
$l11 = (F1229::run($l0, $t13, $t14));
$t16 = namespace\__loadF64($l1 + 232);
$l12 = (namespace\__loadI32($l1 + 280));
$l7 = (namespace\__loadI64((($l1 + 200) & 0xFFFFFFFF)));
$l13 = (int)(($l7 === 0));
$l14 = (namespace\__loadI328U($l1 + 298));
$t20 = namespace\__loadI328U($l1 + 297);
$t21 = namespace\__loadI328U($l1 + 300);
$t22 = namespace\__loadI328U($l1 + 303);
$t23 = namespace\__loadF64($l1 + 272);
$t24 = namespace\__loadI328U($l1 + 304);
namespace\__storeI3216($l2 + 30, (F100::run($l0, namespace\__f32($t16), ($l1 + 293) & 0xFFFFFFFF, $l12, $l11, (((($l13) ? 0 : 4) | (((($l14 << (1 & 31)) & 0xFFFFFFFF) | $t20) & 3)) | ((($t21 << (3 & 31)) & 0xFFFFFFFF) & 8)) | ((($t22 << (4 & 31)) & 0xFFFFFFFF) & 16), namespace\__f32($t23), $t24)));
namespace\__storeI3216($l2 + 28, $l8);
namespace\__storeI32($l2 + 20, $l4);
namespace\__storeI32($l2 + 16, $l9);
namespace\__storeF64($l2, (namespace\__loadF64($l1 + 224)));
namespace\__storeI32($l2 + 24, (namespace\__loadI32($l1 + 284)));
namespace\__storeF32($l2 + 12, namespace\__f32((namespace\__loadF64($l1 + 256))));
namespace\__storeF32($l2 + 8, namespace\__f32((namespace\__loadF64($l1 + 216))));
$l4 = (F1225::run($l0, $l2));
if ((($l12 < 14))) { goto B100; }
$t32 = namespace\__loadI328U($l0 + 242);
if ((((($l14 | $t32) & 255) === 0))) { goto B99; }
B100:
F122::run($l0, $l4, ($l1 + 120) & 0xFFFFFFFF);
B99:
if (($l13)) { goto B109; }
$t35 = namespace\__loadI32($l1 + 192);
F1230::run($l0, $l4, $t35, $l7);
B109:
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return $l4;
}
}
