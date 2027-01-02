<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1740 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l12 = ($__bloodpdfEngineG0 - 560) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$l2 = (F1716::run($l1, $l2, $l4, $l5, $l6, $l7));
$l13 = (namespace\__loadI64($l1 + 32));
namespace\__storeI64($l1 + 32, 0);
$l14 = (namespace\__loadI64($l1 + 40));
namespace\__storeI64($l1 + 40, 0);
$l15 = (namespace\__loadI64($l1 + 48));
namespace\__storeI64($l1 + 48, 0);
namespace\__storeI64($l12 + 536, 0);
namespace\__storeI64($l12 + 544, 0);
namespace\__storeI64($l12 + 552, 0);
namespace\__storeI64($l12 + 512, $l13);
namespace\__storeI64($l12 + 520, $l14);
namespace\__storeI64($l12 + 528, $l15);
$l11 = ($l11 + 1) & 0xFFFFFFFF;
if ((($l11 === 0))) { goto B30; }
$l16 = (namespace\__loadI64($l7 + 8));
F1728::run(($l12 + 232) & 0xFFFFFFFF, ($l12 + 512) & 0xFFFFFFFF, $l3, $l4, $l5, $l6, $l7, $l8, ($l12 + 536) & 0xFFFFFFFF, $l9, $l10, $l11);
$l17 = ($l1 + 32) & 0xFFFFFFFF;
$t6 = namespace\__loadI32($l17);
$t7 = namespace\__loadI64($l17 + 8);
$t8 = namespace\__loadI64($l17 + 16);
namespace\f150($t6, $t7, $t8);
namespace\__storeI64($l17 + 16, (namespace\__loadI64($l12 + 248)));
namespace\__storeI64($l17 + 8, (namespace\__loadI64($l12 + 240)));
namespace\__storeI64($l17, (namespace\__loadI64($l12 + 232)));
if (((($l2 & 1) === 0))) { goto B48; }
$l13 = (namespace\__loadI64($l7 + 8));
if ((($l13 === 0))) { goto B48; }
namespace\__storeI64($l7 + 8, (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1)));
B48:
$l1 = 0;
$l13 = 0;
$l18 = (namespace\__loadI64($l12 + 544));
if ((($l18 === 0))) { goto B59; }
namespace\f73($l12, 0, 0, 0, 184, $l18, 0, 1623323545);
$l1 = (namespace\__loadI32($l12));
$l13 = (namespace\__loadI64($l12 + 16));
B59:
$l7 = ($l12 + 208) & 0xFFFFFFFF;
$l2 = ($l12 + 184) & 0xFFFFFFFF;
namespace\__store24($l12 + 488, $l13, 0, $l1);
$l19 = (\is_int($v64 = 0 - $l16) ? $v64 : namespace\__sub64(0, $l16));
$l8 = namespace\__mul32((($l16 & 0xFFFFFFFF)), 96);
$l11 = ((($l12 + 48) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF;
$l20 = (namespace\__loadI64($l12 + 552));
$l9 = (namespace\__loadI32($l12 + 536));
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === $l18))) { goto B84; }
$l1 = ($l9 + (namespace\__mul32((($l14 & 0xFFFFFFFF)), 184))) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l12 + 376) & 0xFFFFFFFF, $l1, 112);
namespace\__storeI64($l12 + 352, (namespace\__loadI64($l1 + 136)));
namespace\__storeI64($l12 + 360, (namespace\__loadI64($l1 + 144)));
namespace\__storeI64($l12 + 368, (namespace\__loadI64($l1 + 152)));
namespace\__storeI64($l12 + 328, (namespace\__loadI64($l1 + 160)));
namespace\__storeI64($l12 + 336, (namespace\__loadI64($l1 + 168)));
namespace\__storeI64($l12 + 344, (namespace\__loadI64($l1 + 176)));
$l21 = (namespace\__loadI64($l1 + 128));
$l10 = (namespace\__loadI32($l1 + 112));
$l15 = (namespace\__loadI64($l1 + 120));
namespace\__zero24($l12 + 48);
if ((!(($l16 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B112; }
$l13 = (\is_int($v64 = $l19 + $l15) ? $v64 : namespace\__add64($l19, $l15));
$l1 = (((($l15 === 0)) ? 1299584 : $l10) + $l8) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B112; }
$t33 = F247::run(($l12 + 48) & 0xFFFFFFFF, 96, 1063451357);
namespace\__copy($__bloodpdfEngineM, $t33, $l1, 96);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l1 = ($l1 + 96) & 0xFFFFFFFF;
continue 1;
}
B112:
namespace\__storeI64($l12 + 320, (namespace\__loadI64($l12 + 64)));
namespace\__storeI64($l12 + 312, (namespace\__loadI64($l12 + 56)));
namespace\__storeI64($l12 + 304, (namespace\__loadI64($l12 + 48)));
if ((($l21 === 0))) { goto B134; }
namespace\f80($l10);
B134:
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
namespace\__copy($__bloodpdfEngineM, ($l12 + 48) & 0xFFFFFFFF, ($l12 + 376) & 0xFFFFFFFF, 112);
namespace\__fill($__bloodpdfEngineM, ($l12 + 376) & 0xFFFFFFFF, 0, 112);
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l12 + 368)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l12 + 360)));
namespace\__storeI64($l2, (namespace\__loadI64($l12 + 352)));
namespace\__storeI64($l7, (namespace\__loadI64($l12 + 328)));
namespace\__storeI64($l7 + 8, (namespace\__loadI64($l12 + 336)));
namespace\__storeI64($l7 + 16, (namespace\__loadI64($l12 + 344)));
namespace\__storeI64($l11 + 16, (namespace\__loadI64($l12 + 320)));
namespace\__storeI64($l11 + 8, (namespace\__loadI64($l12 + 312)));
namespace\__storeI64($l11, (namespace\__loadI64($l12 + 304)));
namespace\__storeI64($l12 + 352, 0);
namespace\__storeI64($l12 + 360, 0);
namespace\__storeI64($l12 + 368, 0);
namespace\__storeI64($l12 + 328, 0);
namespace\__storeI64($l12 + 336, 0);
namespace\__storeI64($l12 + 344, 0);
F1721::run(($l12 + 488) & 0xFFFFFFFF, ($l12 + 48) & 0xFFFFFFFF);
continue 1;
}
B84:
$l13 = (namespace\__loadI64(0 + 1299352));
$l14 = $l13 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l14 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1)))) | ($l13 & -4294967296));
F1731::run($l9, ($l9) ? ((($l20 === 0)) ? $l18 : 0) : $l18, $l20);
namespace\__storeI6432(0 + 1299352, $l13);
namespace\__storeI64($l12 + 280, 0);
namespace\__storeI64($l12 + 288, 0);
namespace\__storeI64($l12 + 296, 0);
if ((((namespace\__loadI64($l12 + 496)) === 0))) { goto B179; }
namespace\__storeI64($l17, 0);
namespace\__storeI64($l17 + 8, 0);
namespace\__storeI64($l17 + 16, 0);
namespace\__zero24($l12 + 256);
F1729::run(($l12 + 24) & 0xFFFFFFFF, ($l12 + 232) & 0xFFFFFFFF, 1, $l3, $l4, $l5, $l6, ($l12 + 256) & 0xFFFFFFFF, ($l12 + 280) & 0xFFFFFFFF, 0);
if ((((namespace\__loadI64($l12 + 272)) === 0))) { goto B190; }
namespace\f80((namespace\__loadI6432U($l12 + 256)));
B190:
$t53 = namespace\__loadI32($l17);
$t54 = namespace\__loadI64($l17 + 8);
$t55 = namespace\__loadI64($l17 + 16);
namespace\f150($t53, $t54, $t55);
namespace\__storeI64($l17 + 16, (namespace\__loadI64($l12 + 40)));
namespace\__storeI64($l17 + 8, (namespace\__loadI64($l12 + 32)));
namespace\__storeI64($l17, (namespace\__loadI64($l12 + 24)));
B179:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l12 + 504)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l12 + 496)));
namespace\__storeI64($l0, (namespace\__loadI64($l12 + 488)));
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l12 + 280)));
namespace\__storeI64($l0 + 32, (namespace\__loadI64($l12 + 288)));
namespace\__storeI64($l0 + 40, (namespace\__loadI64($l12 + 296)));
$__bloodpdfEngineG0 = ($l12 + 560) & 0xFFFFFFFF;
return;
B30:
namespace\f45(811661772, 30);
namespace\__trap();
}
}
