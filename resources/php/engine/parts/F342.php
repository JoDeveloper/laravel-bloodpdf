<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F342 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l4 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (namespace\__loadI32($l0 + 96));
namespace\__storeI64($l0 + 96, 0);
$l6 = (namespace\__loadI64($l0 + 104));
namespace\__storeI64($l0 + 104, 0);
$l7 = (namespace\__loadI64($l0 + 112));
namespace\__storeI64($l0 + 112, 0);
$l8 = $l6;
$l0 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B23; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 176) & 0xFFFFFFFF, $l0, 64);
if ((($l7 !== 0))) { goto B29; }
F343::run(($l4 + 176) & 0xFFFFFFFF);
B29:
$l9 = (namespace\__loadI64($l4 + 192));
namespace\__storeI64($l4 + 48, $l9);
namespace\__storeI64($l4 + 40, (namespace\__loadI64($l4 + 184)));
namespace\__storeI64($l4 + 32, (namespace\__loadI64($l4 + 176)));
if ((($l9 > 0))) { goto B42; }
if ((($l9 !== -5764607523034234880))) { goto B41; }
B42:
namespace\f115(($l4 + 32) & 0xFFFFFFFF);
B41:
namespace\__storeI64($l4 + 168, (namespace\__loadI64($l4 + 48)));
namespace\__storeI64($l4 + 160, (namespace\__loadI64($l4 + 40)));
namespace\__storeI64($l4 + 152, (namespace\__loadI64($l4 + 32)));
$l10 = 0;
F257::run($l4, $l2, ($l4 + 176) & 0xFFFFFFFF, 0);
if (((namespace\__loadI328U($l4)))) { goto B59; }
$l11 = 0;
$l12 = 1098293;
$l9 = 0;
goto B58;
B59:
$l9 = (namespace\__loadI64($l4 + 24));
$l11 = (namespace\__loadI64($l4 + 16));
$l10 = (namespace\__loadI32($l4 + 12));
$l12 = (namespace\__loadI32($l4 + 8));
B58:
namespace\__storeI32($l4 + 132, $l10);
namespace\__storeI32($l4 + 128, $l12);
namespace\__storeI64($l4 + 144, $l9);
namespace\__storeI64($l4 + 136, $l11);
if (((((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $l11) === 0))) { goto B82; }
namespace\__store24($l4 + 104, 0, 6, 1090929);
namespace\f184(($l4 + 152) & 0xFFFFFFFF, ($l4 + 104) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 168)) < 1))) { goto B90; }
namespace\f64(($l4 + 152) & 0xFFFFFFFF);
B90:
namespace\f179(($l4 + 104) & 0xFFFFFFFF, 1094537, 3, 1085635961);
namespace\f184(($l4 + 128) & 0xFFFFFFFF, ($l4 + 104) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 144)) < 1))) { goto B98; }
namespace\f64(($l4 + 128) & 0xFFFFFFFF);
B98:
$l10 = (namespace\f69($l3, 24, 1085635961));
namespace\__storeI64($l10 + 16, (namespace\__loadI64($l4 + 120)));
namespace\__storeI64($l10 + 8, (namespace\__loadI64($l4 + 112)));
namespace\__storeI64($l10, (namespace\__loadI64($l4 + 104)));
goto B81;
B82:
if ((($l9 < 1))) { goto B114; }
namespace\f64(($l4 + 128) & 0xFFFFFFFF);
B114:
if ((((namespace\__loadI64($l4 + 168)) < 1))) { goto B81; }
namespace\f64(($l4 + 152) & 0xFFFFFFFF);
B81:
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l0 = ($l0 + 64) & 0xFFFFFFFF;
continue 1;
}
B23:
$l9 = (namespace\__loadI64(0 + 1299352));
$l8 = $l9 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l8 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1)))) | ($l9 & -4294967296));
F344::run($l5, ($l5) ? ((($l7 === 0)) ? $l6 : 0) : $l6, $l7);
namespace\__storeI6432(0 + 1299352, $l9);
$t32 = namespace\__loadI32($l1 + 48);
$t33 = namespace\__loadI64($l1 + 56);
F253::run(($l4 + 80) & 0xFFFFFFFF, $l2, $t32, $t33);
$t34 = namespace\__loadI32($l1 + 48);
$t35 = namespace\__loadI64($l1 + 56);
$t36 = namespace\__loadI64($l1 + 64);
F345::run($t34, $t35, $t36);
namespace\__zero24($l1 + 48);
$l8 = (namespace\__loadI64($l4 + 88));
$l9 = $l8;
$l12 = (namespace\__loadI32($l4 + 80));
$l0 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B151; }
namespace\__storeI64($l4 + 72, (namespace\__loadI64($l0 + 16)));
namespace\__storeI64($l4 + 64, (namespace\__loadI64($l0 + 8)));
namespace\__storeI64($l4 + 56, (namespace\__loadI64($l0)));
$l10 = (namespace\f69($l3, 24, 1085635961));
namespace\__storeI64($l10 + 16, (namespace\__loadI64($l4 + 72)));
namespace\__storeI64($l10 + 8, (namespace\__loadI64($l4 + 64)));
namespace\__storeI64($l10, (namespace\__loadI64($l4 + 56)));
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l0 = ($l0 + 24) & 0xFFFFFFFF;
continue 1;
}
B151:
$l9 = (namespace\__loadI64(0 + 1299352));
$l11 = $l9 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l11 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1)))) | ($l9 & -4294967296));
$l11 = (namespace\__loadI64($l4 + 96));
namespace\f315($l12, ($l12) ? ((($l11 === 0)) ? $l8 : 0) : $l8, $l11);
namespace\__storeI6432(0 + 1299352, $l9);
$__bloodpdfEngineG0 = ($l4 + 240) & 0xFFFFFFFF;
}
}
