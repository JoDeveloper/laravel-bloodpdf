<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1847 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = ($__bloodpdfEngineG0 - 288) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if ((((namespace\__loadI328U($l1 + 160)) === 0))) { goto B6; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 216) & 0xFFFFFFFF, ($l1 + 168) & 0xFFFFFFFF, 72);
F1552::run(($l4 + 216) & 0xFFFFFFFF);
if (((($l3 & 1) === 0))) { goto B12; }
F2038::run(($l4 + 216) & 0xFFFFFFFF);
B12:
$l1 = (namespace\f281($l0, 624, 2472131761));
namespace\__copy($__bloodpdfEngineM, ($l1 + 104) & 0xFFFFFFFF, ($l4 + 216) & 0xFFFFFFFF, 72);
namespace\__storeI328($l1, 19);
goto B5;
B6:
if ((((namespace\__loadI328U($l1)) === 0))) { goto B23; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 64) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 152);
$l1 = ($l4 + 120) & 0xFFFFFFFF;
F1552::run($l1);
if (((($l3 & 1) === 0))) { goto B30; }
F2038::run($l1);
B30:
$l1 = (namespace\f281($l0, 624, 2472131761));
namespace\__copy($__bloodpdfEngineM, ($l1 + 104) & 0xFFFFFFFF, ($l4 + 64) & 0xFFFFFFFF, 152);
namespace\__storeI328($l1, 20);
goto B5;
B23:
if ((((namespace\__loadI328U($l1 + 240)) === 0))) { goto B4; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 8) & 0xFFFFFFFF, ($l1 + 248) & 0xFFFFFFFF, 56);
F1552::run(($l4 + 8) & 0xFFFFFFFF);
if (((($l3 & 1) === 0))) { goto B46; }
F2038::run(($l4 + 8) & 0xFFFFFFFF);
B46:
$l1 = (namespace\f281($l0, 624, 2472131761));
namespace\__copy($__bloodpdfEngineM, ($l1 + 104) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF, 56);
namespace\__storeI328($l1, 21);
B5:
namespace\__storeI64($l1 + 40, 0);
namespace\__storeI64($l1 + 48, 0);
namespace\__storeI64($l1 + 56, 0);
namespace\__storeI64($l1 + 64, 0);
namespace\__storeI64($l1 + 88, 0);
namespace\__storeI64($l1 + 80, -4647714812233515008);
namespace\__storeI64($l1 + 72, -4647714812233515008);
namespace\__storeI64($l1 + 96, 0);
namespace\__storeI64($l1 + 32, (namespace\__loadI64($l2 + 24)));
namespace\__storeI64($l1 + 24, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l2)));
$t16 = namespace\__loadI64($l0 + 8);
namespace\__storeI64($l0 + 8, (\is_int($v64 = $t16 + 1) ? $v64 : namespace\__add64($t16, 1)));
B4:
$__bloodpdfEngineG0 = ($l4 + 288) & 0xFFFFFFFF;
}
}
