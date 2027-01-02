<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1785 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l14 = 0;
$l10 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$l11 = (\is_int($v64 = $l1 + 1) ? $v64 : namespace\__add64($l1, 1));
$l12 = ($l0 + 4294967272) & 0xFFFFFFFF;
$l13 = $l3 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
if (((((int)(($l11 === 0))) === 0))) { goto B12; }
$l13 = 2;
goto B9;
B12:
$l12 = ($l12 + 24) & 0xFFFFFFFF;
if (((((F421::run($l12, $l2)) & 1) === 0))) { continue 1; }
break;
}
namespace\__zero24($l10 + 104);
$l14 = ($l9 + 1) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === 0))) { goto B29; }
if (((((F421::run($l0, $l2)) & 1) === 0))) { goto B35; }
$l9 = (namespace\__loadI32($l10 + 104));
$l11 = (namespace\__loadI64($l10 + 112));
F706::run(($l10 + 32) & 0xFFFFFFFF, (($l11 === 0)) ? 1299584 : $l9, $l11);
namespace\__storeI64($l10 + 96, (namespace\__loadI64($l10 + 48)));
namespace\__storeI64($l10 + 88, (namespace\__loadI64($l10 + 40)));
namespace\__storeI64($l10 + 80, (namespace\__loadI64($l10 + 32)));
$l12 = (F1031::run(($l10 + 80) & 0xFFFFFFFF, $l4, $l5, $l6, $l7, $l8, $l14));
if ((((namespace\__loadI64($l10 + 96)) < 1))) { goto B52; }
namespace\f64(($l10 + 80) & 0xFFFFFFFF);
B52:
$l11 = (namespace\__loadI64($l10 + 120));
if ((($l3 ^ $l12) & 1)) { goto B60; }
if ((($l11 === 0))) { goto B9; }
namespace\f80($l9);
goto B9;
B60:
if ((($l11 === 0))) { goto B68; }
namespace\f80($l9);
B68:
namespace\__zero24($l10 + 104);
goto B34;
B35:
if ((((namespace\__loadI64($l10 + 112)) === 0))) { goto B78; }
namespace\f95(($l10 + 104) & 0xFFFFFFFF, 32);
B78:
$t20 = namespace\__loadI32($l0);
$l11 = (namespace\__loadI64((($l0 + 16) & 0xFFFFFFFF)));
$l12 = (int)(($l11 < -6917529027641081856));
$t22 = namespace\__loadI64((($l0 + 8) & 0xFFFFFFFF));
namespace\f94(($l10 + 104) & 0xFFFFFFFF, ($l12) ? $l0 : $t20, ($l12) ? (((($l11 >> 56) & 255)) & 31) : $t22);
B34:
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
$l0 = ($l0 + 24) & 0xFFFFFFFF;
continue 1;
}
B29:
$l0 = (namespace\__loadI32($l10 + 104));
$l11 = (namespace\__loadI64($l10 + 112));
F706::run(($l10 + 8) & 0xFFFFFFFF, (($l11 === 0)) ? 1299584 : $l0, $l11);
$l11 = (namespace\__loadI64($l10 + 24));
namespace\__storeI64($l10 + 72, $l11);
namespace\__storeI64($l10 + 64, (namespace\__loadI64($l10 + 16)));
namespace\__storeI64($l10 + 56, (namespace\__loadI64($l10 + 8)));
if ((((namespace\__loadI64($l10 + 120)) === 0))) { goto B108; }
namespace\f80($l0);
B108:
$l0 = (F1031::run(($l10 + 56) & 0xFFFFFFFF, $l4, $l5, $l6, $l7, $l8, $l14));
if ((($l11 < 1))) { goto B116; }
namespace\f64(($l10 + 56) & 0xFFFFFFFF);
B116:
$l13 = $l0 & 1;
B9:
$__bloodpdfEngineG0 = ($l10 + 128) & 0xFFFFFFFF;
return $l13;
}
}
