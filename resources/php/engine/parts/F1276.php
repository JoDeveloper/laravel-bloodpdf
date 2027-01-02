<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1276 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l13 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
namespace\__zero24($l13 + 128);
namespace\__storeI64($l13 + 120, 0);
if ((((namespace\__loadI64($l2 + 8)) === 0))) { goto B14; }
if (((namespace\__loadI328U($l10)))) { goto B19; }
$l14 = (namespace\__loadF64($l4));
goto B18;
B19:
namespace\__storeI328($l10, 0);
$l14 = (namespace\__loadF64($l11));
namespace\__storeI64($l11, 0);
$l15 = (namespace\__loadF64($l11 + 8));
namespace\__storeI64($l11 + 8, 0);
$t7 = namespace\__loadF64($l4);
$l14 = ($l14 + $l15) + $t7;
B18:
$l16 = (namespace\__loadI64($l2));
namespace\__storeI64($l2, 0);
$l17 = (namespace\__loadI64($l2 + 8));
namespace\__storeI64($l2 + 8, 0);
$l18 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l2 + 16, 0);
namespace\__storeI64($l13 + 168, $l18);
namespace\__storeI64($l13 + 160, $l17);
namespace\__storeI64($l13 + 152, $l16);
F1280::run(($l13 + 120) & 0xFFFFFFFF, $l0, $l1, ($l13 + 152) & 0xFFFFFFFF, $l3, $l14, $l5, $l6, $l7, $l8);
$l5 = (namespace\__loadF64($l13 + 144));
$l16 = (namespace\__loadI64($l13 + 136));
$l17 = (namespace\__loadI64($l13 + 128));
$l8 = $l17;
$l11 = (namespace\__loadI32($l13 + 120));
$l2 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B60; }
namespace\__copy($__bloodpdfEngineM, ($l13 + 8) & 0xFFFFFFFF, $l2, 112);
namespace\f145($l9, ($l13 + 8) & 0xFFFFFFFF);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l2 = ($l2 + 112) & 0xFFFFFFFF;
continue 1;
}
B60:
$l8 = (namespace\__loadI64(0 + 1299352));
$l18 = $l8 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l18 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l18 + 1) ? $v64 : namespace\__add64($l18, 1)))) | ($l8 & -4294967296));
namespace\f150($l11, ($l11) ? ((($l16 === 0)) ? $l17 : 0) : $l17, $l16);
namespace\__storeF64($l4, $l14 + $l5);
namespace\__storeI6432(0 + 1299352, $l8);
namespace\__storeI328($l12, 1);
B14:
$__bloodpdfEngineG0 = ($l13 + 176) & 0xFFFFFFFF;
}
}
