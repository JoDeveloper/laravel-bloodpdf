<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2322 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l9 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
if ((((namespace\__loadI64($l2 + 8)) === 0))) { goto B12; }
$l10 = ($l9 + 72) & 0xFFFFFFFF;
$l11 = ($l9 + 48) & 0xFFFFFFFF;
$l12 = ($l9 + 24) & 0xFFFFFFFF;
$l13 = ((($l9 + 104) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
namespace\__zero24($l9 + 152);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 !== 0))) { goto B26; }
$l14 = ($l0 + 16) & 0xFFFFFFFF;
$l0 = (namespace\__loadI32($l8));
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l13 = ($l14 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = $l13;
if ((($l1 === $l6))) { goto B23; }
$l13 = ($l5 + 24) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l15 = (namespace\__loadI64($l5));
$t6 = namespace\__loadI64((($l5 + 4294967288) & 0xFFFFFFFF));
if (((((($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $t6) === 0))) { continue 1; }
break;
}
$l5 = ($l5 + 4294967280) & 0xFFFFFFFF;
$l15 = (namespace\__loadI64($l5 + 16));
namespace\__storeI64($l9 + 16, $l15);
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l5 + 8)));
namespace\__storeI64($l9, (namespace\__loadI64($l5)));
if ((($l15 > 0))) { goto B59; }
if ((($l15 !== -5764607523034234880))) { goto B58; }
B59:
namespace\f73($l9);
B58:
namespace\__storeI64($l12 + 16, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l12 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l12, (namespace\__loadI64($l2)));
F1761::run($l12);
namespace\__storeI64($l11 + 16, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l11 + 8, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l11, (namespace\__loadI64($l4)));
$l15 = (namespace\__loadI64($l9 + 64));
if ((($l15 > 0))) { goto B81; }
if ((($l15 !== -5764607523034234880))) { goto B80; }
B81:
namespace\f73($l11);
B80:
namespace\__storeI64($l10 + 16, (namespace\__loadI64($l9 + 168)));
namespace\__storeI64($l10 + 8, (namespace\__loadI64($l9 + 160)));
namespace\__storeI64($l10, (namespace\__loadI64($l9 + 152)));
F1762::run($l10);
namespace\__storeI32($l9 + 100, $l3);
namespace\__storeI32($l9 + 96, $l0);
$t25 = namespace\f74($l7, 104, 2197549717);
namespace\__copy($__bloodpdfEngineM, $t25, $l9, 104);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
if ((($l0 === 0))) { goto B11; }
namespace\__storeI32($l8, $l0);
continue 1;
}
B26:
$l15 = (namespace\__loadI64($l5 + 16));
namespace\__storeI64($l9 + 120, $l15);
namespace\__storeI64($l9 + 112, (namespace\__loadI64($l5 + 8)));
namespace\__storeI64($l9 + 104, (namespace\__loadI64($l5)));
if ((($l15 > 0))) { goto B117; }
if ((($l15 !== -5764607523034234880))) { goto B116; }
B117:
namespace\f73(($l9 + 104) & 0xFFFFFFFF);
B116:
namespace\__storeI64($l13 + 16, (namespace\__loadI64((($l5 + 40) & 0xFFFFFFFF))));
namespace\__storeI64($l13 + 8, (namespace\__loadI64((($l5 + 32) & 0xFFFFFFFF))));
namespace\__storeI64($l13, (namespace\__loadI64((($l5 + 24) & 0xFFFFFFFF))));
$l15 = (namespace\__loadI64($l9 + 144));
if ((($l15 > 0))) { goto B132; }
if ((($l15 !== -5764607523034234880))) { goto B131; }
B132:
namespace\f73($l13);
B131:
$t38 = namespace\f74(($l9 + 152) & 0xFFFFFFFF, 48, 2197549717);
namespace\__copy($__bloodpdfEngineM, $t38, ($l9 + 104) & 0xFFFFFFFF, 48);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l5 = ($l5 + 48) & 0xFFFFFFFF;
continue 1;
}
B23:
$t39 = namespace\__loadI32($l9 + 152);
$t40 = namespace\__loadI64($l9 + 160);
$t41 = namespace\__loadI64($l9 + 168);
F325::run($t39, $t40, $t41);
B12:
$__bloodpdfEngineG0 = ($l9 + 176) & 0xFFFFFFFF;
return;
B11:
namespace\f45(1098774858, 49);
namespace\__trap();
}
}
