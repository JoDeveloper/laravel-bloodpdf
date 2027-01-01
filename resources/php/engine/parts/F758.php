<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F758 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0;
$l7 = ($__bloodpdfEngineG0 - 432) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l5 = (F70::run($l5));
namespace\__storeI32($l0 + 656, $l5);
namespace\__fill($__bloodpdfEngineM, ($l7 + 160) & 0xFFFFFFFF, 0, 232);
namespace\__storeI64($l7 + 176, 4607182418800017408);
namespace\__storeI64($l7 + 152, 4607182418800017408);
namespace\__fill($__bloodpdfEngineM, ($l7 + 392) & 0xFFFFFFFF, 0, 36);
namespace\__storeI328($l7 + 427, 1);
namespace\__storeI32($l7 + 420, (namespace\__loadI32($l1 + 852)));
$l8 = (namespace\__loadI64($l4 + 8));
namespace\f97(($l7 + 128) & 0xFFFFFFFF, namespace\__add64(((\is_int($v64 = $l8 * 48) ? $v64 : namespace\__mul64($l8, 48))), 64));
namespace\__fill($__bloodpdfEngineM, ($l7 + 64) & 0xFFFFFFFF, 0, 59);
$l0 = ($l1 + 280) & 0xFFFFFFFF;
$t3 = namespace\__loadI32($l4);
$l9 = (($l8 === 0)) ? 1298688 : $t3;
F1117::run($l0, ($l7 + 152) & 0xFFFFFFFF, ($l7 + 128) & 0xFFFFFFFF, ($l7 + 64) & 0xFFFFFFFF, $l9, $l8, 0, $l8, $l2, $l3, 1298688, 0, 1298688, 0, 1298688, 0, 1298688, 0, 1298688, 0, $l6, 0, $l5);
F1118::run(0, 0, 0);
F1119::run(($l7 + 64) & 0xFFFFFFFF, ($l7 + 128) & 0xFFFFFFFF);
F721::run(($l7 + 64) & 0xFFFFFFFF);
F1120::run(($l7 + 32) & 0xFFFFFFFF, $l9, $l8, 0, $l8, $l2, $l3);
$l3 = (namespace\__loadF64($l7 + 56));
$l2 = (namespace\__loadF64($l7 + 48));
$l10 = (namespace\__loadF64($l7 + 40));
$l11 = (namespace\__loadF64($l7 + 32));
F452::run($l4, 0);
namespace\f97(($l7 + 8) & 0xFFFFFFFF, 256);
F1121::run(($l7 + 8) & 0xFFFFFFFF, $l11, $l10, $l2, $l3);
namespace\f98(($l7 + 8) & 0xFFFFFFFF, 1091962, 12);
F1122::run($l0, ($l7 + 8) & 0xFFFFFFFF, 1298688, 0, 1298688, 0, 1298688, 0, 1298688, 0, ($l7 + 152) & 0xFFFFFFFF);
F1123::run(($l7 + 152) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 144));
$l5 = (namespace\__loadI32($l7 + 8));
$l12 = (namespace\__loadI64($l7 + 16));
$l9 = (namespace\__loadI32($l7 + 128));
$l13 = (namespace\__loadI64($l7 + 136));
$l4 = (F1124::run($l0, (($l12 === 0)) ? 1298688 : $l5, $l12, (($l13 === 0)) ? 1298688 : $l9, $l13, $l6));
if ((($l8 === 0))) { goto B58; }
namespace\f85($l9);
B58:
if ((((namespace\__loadI64($l7 + 24)) === 0))) { goto B63; }
namespace\f85($l5);
B63:
$l6 = (namespace\__loadI32($l1 + 176));
namespace\__storeI32((namespace\f74(($l1 + 168) & 0xFFFFFFFF, 4, 3317547971)), $l4);
F1125::run($l1);
$__bloodpdfEngineG0 = ($l7 + 432) & 0xFFFFFFFF;
return $l6;
}
}
