<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F653 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0.0;
$l13 = ($__bloodpdfEngineG0 - 640) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
namespace\__zero24($l13 + 592);
$l14 = ($l1 + 2616) & 0xFFFFFFFF;
$l15 = ($l1 + 1896) & 0xFFFFFFFF;
$l16 = (namespace\__loadF64($l2 + 8));
$l17 = $l9 + $l16;
$l18 = (namespace\__loadI64($l4 + 16));
$l19 = (namespace\__loadI64($l4 + 8));
$l20 = $l19;
$l21 = (namespace\__loadI32($l4));
$l4 = $l21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 === 0))) { goto B32; }
namespace\__copy($__bloodpdfEngineM, ($l13 + 384) & 0xFFFFFFFF, $l4, 104);
if ((($l18 !== 0))) { goto B38; }
F331::run(($l13 + 384) & 0xFFFFFFFF);
B38:
namespace\__copy($__bloodpdfEngineM, ($l13 + 488) & 0xFFFFFFFF, ($l13 + 384) & 0xFFFFFFFF, 104);
$t6 = namespace\__loadF64($l13 + 496);
F615::run(($l13 + 488) & 0xFFFFFFFF, 0.0, $l17 - $t6, $l15, $l14);
$l20 = (\is_int($v64 = $l20 + -1) ? $v64 : namespace\__add64($l20, -1));
$l4 = ($l4 + 104) & 0xFFFFFFFF;
$t7 = namespace\__loadF64($l13 + 512);
$l17 = $l17 + $t7;
namespace\f474(($l13 + 592) & 0xFFFFFFFF, ($l13 + 488) & 0xFFFFFFFF);
continue 1;
}
B32:
$l20 = (namespace\__loadI64(0 + 1298840));
$l22 = $l20 & 4294967295;
namespace\__storeI64(0 + 1298840, ((($l22 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1)))) | ($l20 & -4294967296));
namespace\f154($l21, ($l21) ? ((($l18 === 0)) ? $l19 : 0) : $l19, $l18);
namespace\__storeI6432(0 + 1298840, $l20);
$l20 = (namespace\__loadI64($l5 + 8));
if (((((int)(($l20 === 0))) === 0))) { goto B61; }
$l4 = 1299072;
goto B60;
B61:
$l4 = (namespace\__loadI32($l5));
if ((((namespace\__loadI64($l5 + 16)) !== 0))) { goto B60; }
namespace\__store24($l13 + 616, 0, $l20, $l4);
namespace\f539(($l13 + 616) & 0xFFFFFFFF, $l20, $l20, 742105273);
$l4 = (namespace\__loadI32($l13 + 616));
$l18 = (namespace\__loadI64($l13 + 624));
namespace\__store24($l5, (namespace\__loadI64($l13 + 632)), $l18, $l4);
B60:
$l9 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 === 0))) { goto B90; }
$t18 = namespace\__loadF64((($l4 + 8) & 0xFFFFFFFF));
F615::run($l4, 0.0, $l9 - $t18, $l15, $l14);
$l20 = (\is_int($v64 = $l20 + -1) ? $v64 : namespace\__add64($l20, -1));
$t19 = namespace\__loadF64((($l4 + 24) & 0xFFFFFFFF));
$l9 = $l9 + $t19;
$l4 = ($l4 + 104) & 0xFFFFFFFF;
continue 1;
}
B90:
$l23 = (namespace\__loadF64($l2 + 16));
namespace\__storeF64($l13 + 24, $l23);
$l24 = (namespace\__loadF64($l2));
namespace\__storeF64($l13 + 8, $l24);
namespace\__storeF64($l13 + 16, $l17);
namespace\__storeF64($l13 + 32, $l9 - $l17);
F146::run(($l13 + 280) & 0xFFFFFFFF, 8, ($l13 + 8) & 0xFFFFFFFF, $l7, $l8, 0, 0, $l5);
namespace\f474(($l13 + 592) & 0xFFFFFFFF, ($l13 + 280) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l6 + 16));
$l19 = (namespace\__loadI64($l6 + 8));
$l20 = $l19;
$l5 = (namespace\__loadI32($l6));
$l4 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l20 === 0))) { goto B122; }
namespace\__copy($__bloodpdfEngineM, ($l13 + 72) & 0xFFFFFFFF, $l4, 104);
if ((($l18 !== 0))) { goto B128; }
F331::run(($l13 + 72) & 0xFFFFFFFF);
B128:
namespace\__copy($__bloodpdfEngineM, ($l13 + 176) & 0xFFFFFFFF, ($l13 + 72) & 0xFFFFFFFF, 104);
$t27 = namespace\__loadF64($l13 + 184);
F615::run(($l13 + 176) & 0xFFFFFFFF, 0.0, $l9 - $t27, $l15, $l14);
$l20 = (\is_int($v64 = $l20 + -1) ? $v64 : namespace\__add64($l20, -1));
$l4 = ($l4 + 104) & 0xFFFFFFFF;
$t28 = namespace\__loadF64($l13 + 200);
$l9 = $l9 + $t28;
namespace\f474(($l13 + 592) & 0xFFFFFFFF, ($l13 + 176) & 0xFFFFFFFF);
continue 1;
}
B122:
$l20 = (namespace\__loadI64(0 + 1298840));
$l22 = $l20 & 4294967295;
namespace\__storeI64(0 + 1298840, ((($l22 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1)))) | ($l20 & -4294967296));
namespace\f154($l5, ($l5) ? ((($l18 === 0)) ? $l19 : 0) : $l19, $l18);
namespace\__storeI6432(0 + 1298840, $l20);
namespace\__storeF64($l13 + 56, $l23);
namespace\__storeF64($l13 + 40, $l24);
namespace\__storeF64($l13 + 48, $l16);
namespace\__storeF64($l13 + 64, $l10 + ($l9 - $l16));
F650::run($l0, $l1, $l2, ($l13 + 40) & 0xFFFFFFFF, ($l13 + 40) & 0xFFFFFFFF, $l11, $l12, ($l13 + 592) & 0xFFFFFFFF, $l3);
$__bloodpdfEngineG0 = ($l13 + 640) & 0xFFFFFFFF;
}
}
