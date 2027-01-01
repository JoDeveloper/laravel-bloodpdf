<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1012 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l4 = ($__bloodpdfEngineG0 - 256) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = ((($l4 + 128) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l6 = ($l4 + 16) & 0xFFFFFFFF;
$l7 = (namespace\__loadI64($l0 + 16));
$l8 = (namespace\__loadI64($l0 + 8));
$l9 = (namespace\__loadI32($l0));
$l10 = $l3 & 1;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === $l11))) { goto B22; }
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
if ((($l8 === 0))) { goto B21; }
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
namespace\__copy($__bloodpdfEngineM, ($l4 + 128) & 0xFFFFFFFF, ($l9 + (namespace\__mul32((($l8 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, 104);
if ((($l7 !== 0))) { goto B30; }
namespace\__store24($l4 + 232, 0, $l8, $l9);
namespace\f539(($l4 + 232) & 0xFFFFFFFF, $l8, $l8, 1627311993);
$l8 = (namespace\__loadI64($l4 + 240));
$l9 = (namespace\__loadI32($l4 + 232));
$l7 = (namespace\__loadI64($l4 + 248));
namespace\__storeI64($l0 + 16, $l7);
namespace\__storeI32($l0 + 4, 0);
namespace\__storeI32($l0, $l9);
F331::run(($l4 + 128) & 0xFFFFFFFF);
B30:
namespace\__storeI64($l0 + 8, $l8);
namespace\__storeI64($l6, (namespace\__loadI64($l4 + 128)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l4 + 136)));
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l4 + 144)));
namespace\__storeI64($l6 + 24, (namespace\__loadI64($l4 + 152)));
$l12 = (namespace\__loadI32($l4 + 160));
$l13 = (namespace\__loadI32($l4 + 164));
$l14 = (namespace\__loadI64($l4 + 168));
$l15 = (namespace\__loadI64($l4 + 176));
namespace\__copy($__bloodpdfEngineM, ($l4 + 48) & 0xFFFFFFFF, $l5, 48);
namespace\__storeI64($l4 + 96, (namespace\__loadI64($l6)));
namespace\__storeI64($l4 + 104, (namespace\__loadI64($l6 + 8)));
namespace\__storeI64($l4 + 112, (namespace\__loadI64($l6 + 16)));
namespace\__storeI64($l4 + 120, (namespace\__loadI64($l6 + 24)));
if ((($l10 === 0))) { goto B75; }
$l3 = (namespace\f74($l1, 104, 1724786551));
namespace\__storeI64($l3 + 48, $l15);
namespace\__storeI64($l3 + 40, $l14);
namespace\__storeI32($l3 + 36, $l13);
namespace\__storeI32($l3 + 32, $l12);
namespace\__storeI64($l3 + 24, (namespace\__loadI64($l4 + 120)));
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l4 + 112)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l4 + 104)));
namespace\__storeI64($l3, (namespace\__loadI64($l4 + 96)));
namespace\__copy($__bloodpdfEngineM, ($l3 + 56) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF, 48);
continue 1;
B75:
namespace\f538($l12, $l14, $l15);
continue 1;
B22:
$__bloodpdfEngineG0 = ($l4 + 256) & 0xFFFFFFFF;
return;
B21:
$l8 = 0;
continue 1;
}
}
}
