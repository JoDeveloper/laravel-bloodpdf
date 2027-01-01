<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1975 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l9 = 0;
$l5 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = (\is_int($v64 = $l1 + 1) ? $v64 : namespace\__add64($l1, 1));
$l7 = ($l0 + 4294967272) & 0xFFFFFFFF;
$l8 = $l3 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
if (((((int)(($l6 === 0))) === 0))) { goto B12; }
$l8 = 2;
goto B9;
B12:
$l7 = ($l7 + 24) & 0xFFFFFFFF;
if (((((F300::run($l7, $l2)) & 1) === 0))) { continue 1; }
break;
}
namespace\__zero24($l5 + 104);
$l9 = ($l4 + 1) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === 0))) { goto B29; }
if (((((F300::run($l0, $l2)) & 1) === 0))) { goto B35; }
$l4 = (namespace\__loadI32($l5 + 104));
$l6 = (namespace\__loadI64($l5 + 112));
F698::run(($l5 + 32) & 0xFFFFFFFF, (($l6 === 0)) ? 1299072 : $l4, $l6);
namespace\__storeI64($l5 + 96, (namespace\__loadI64($l5 + 48)));
namespace\__storeI64($l5 + 88, (namespace\__loadI64($l5 + 40)));
namespace\__storeI64($l5 + 80, (namespace\__loadI64($l5 + 32)));
$l7 = (F1817::run(($l5 + 80) & 0xFFFFFFFF, $l9));
if ((((namespace\__loadI64($l5 + 96)) < 1))) { goto B52; }
namespace\f64(($l5 + 80) & 0xFFFFFFFF);
B52:
$l6 = (namespace\__loadI64($l5 + 120));
if ((($l3 ^ $l7) & 1)) { goto B60; }
if ((($l6 === 0))) { goto B9; }
namespace\f85($l4);
goto B9;
B60:
if ((($l6 === 0))) { goto B68; }
namespace\f85($l4);
B68:
namespace\__zero24($l5 + 104);
goto B34;
B35:
if ((((namespace\__loadI64($l5 + 112)) === 0))) { goto B78; }
namespace\f99(($l5 + 104) & 0xFFFFFFFF, 32);
B78:
$t20 = namespace\__loadI32($l0);
$l6 = (namespace\__loadI64((($l0 + 16) & 0xFFFFFFFF)));
$l7 = (int)(($l6 < -6917529027641081856));
$t22 = namespace\__loadI64((($l0 + 8) & 0xFFFFFFFF));
namespace\f98(($l5 + 104) & 0xFFFFFFFF, ($l7) ? $l0 : $t20, ($l7) ? (((($l6 >> 56) & 255)) & 31) : $t22);
B34:
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
$l0 = ($l0 + 24) & 0xFFFFFFFF;
continue 1;
}
B29:
$l0 = (namespace\__loadI32($l5 + 104));
$l6 = (namespace\__loadI64($l5 + 112));
F698::run(($l5 + 8) & 0xFFFFFFFF, (($l6 === 0)) ? 1299072 : $l0, $l6);
$l6 = (namespace\__loadI64($l5 + 24));
namespace\__storeI64($l5 + 72, $l6);
namespace\__storeI64($l5 + 64, (namespace\__loadI64($l5 + 16)));
namespace\__storeI64($l5 + 56, (namespace\__loadI64($l5 + 8)));
if ((((namespace\__loadI64($l5 + 120)) === 0))) { goto B108; }
namespace\f85($l0);
B108:
$l0 = (F1817::run(($l5 + 56) & 0xFFFFFFFF, $l9));
if ((($l6 < 1))) { goto B116; }
namespace\f64(($l5 + 56) & 0xFFFFFFFF);
B116:
$l8 = $l0 & 1;
B9:
$__bloodpdfEngineG0 = ($l5 + 128) & 0xFFFFFFFF;
return $l8;
}
}
