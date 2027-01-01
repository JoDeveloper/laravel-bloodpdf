<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1317 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l5 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F1338::run(($l5 + 142) & 0xFFFFFFFF, $l2);
if (($l4 & 1)) { goto B18; }
if (((($l3 & 1) === 0))) { goto B18; }
if (((namespace\__loadI328U($l1 + 785)) & 1)) { goto B18; }
$l6 = (namespace\__loadI64($l2 + 16));
$t5 = namespace\__loadI64($l2 + 8);
$l7 = (($l6 < -6917529027641081856)) ? (((($l6 >> 56) & 255)) & 31) : $t5;
if ((($l7 === 0))) { goto B18; }
if (((namespace\__loadI328U($l5 + 142)) & 1)) { goto B17; }
B18:
F1540::run(($l5 + 112) & 0xFFFFFFFF, $l1, $l2, $l3, 1, $l4);
$l6 = -1;
$l7 = (namespace\__loadI64($l5 + 120));
$l8 = (namespace\__loadI32($l5 + 112));
$l4 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
if ((($l7 === $l6))) { goto B16; }
$l3 = (namespace\__loadI32($l4));
$l4 = ($l4 + 28) & 0xFFFFFFFF;
if ((($l3 !== 3221225471))) { continue 1; }
break;
}
$l6 = 0;
$l4 = 0;
$l9 = 0;
$l10 = (namespace\__loadI64($l2 + 16));
$t15 = namespace\__loadI64($l2 + 8);
$l10 = (($l10 < -6917529027641081856)) ? (((($l10 >> 56) & 255)) & 31) : $t15;
if ((($l10 === 0))) { goto B58; }
namespace\f78(($l5 + 24) & 0xFFFFFFFF, 0, 0, 0, 4, $l10, 0, 1088746255);
$l4 = (namespace\__loadI32($l5 + 24));
$l9 = (namespace\__loadI64($l5 + 40));
B58:
namespace\__store24($l5 + 184, $l9, 0, $l4);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l6 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B77; }
$l6 = 0;
$l11 = (namespace\__loadI32($l5 + 184));
$l9 = (namespace\__loadI64($l5 + 192));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 !== $l7))) { goto B87; }
if ((((namespace\__loadI64($l5 + 200)) === 0))) { goto B16; }
namespace\f85($l11);
goto B16;
B87:
$l4 = ($l6 & 0xFFFFFFFF);
$l12 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l6 = $l12;
$l13 = ($l8 + ((($l4 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI32($l13)) !== 3221225471))) { continue 1; }
$l6 = 0;
namespace\__zero24($l5 + 144);
$l4 = (namespace\__loadI32($l13 + 16));
$l3 = ($l11 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l2 = (namespace\__loadI32($l13 + 12));
$l10 = $l4;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 32))) { goto B114; }
if ((((($l2 >> ($l4 & 31)) & 1) === 0))) { goto B119; }
if ((!namespace\__ltu64(((\is_int($v64 = $l10 + $l6) ? $v64 : namespace\__add64($l10, $l6))), $l9))) { goto B119; }
$l14 = (namespace\__loadI32($l3));
namespace\__storeI32((namespace\f74(($l5 + 144) & 0xFFFFFFFF, 4, 1088746255)), $l14);
B119:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l3 = ($l3 + 4) & 0xFFFFFFFF;
continue 1;
}
B114:
$l2 = (namespace\__loadI32($l5 + 144));
$t35 = namespace\__loadI64($l5 + 152);
F1029::run($l5, $l2, $t35);
$l6 = (namespace\__loadI64($l5 + 16));
$l10 = (namespace\__loadI64($l5 + 8));
$l4 = (namespace\__loadI32($l5 + 4));
$l3 = (namespace\__loadI32($l5));
if ((((namespace\__loadI64($l5 + 160)) === 0))) { goto B147; }
namespace\f85($l2);
B147:
namespace\__storeI32($l13, (F121::run($l1, $l3, $l4, $l10, $l6)) | 1073741824);
$l6 = $l12;
continue 1;
}
B77:
F119::run(($l5 + 168) & 0xFFFFFFFF, $l2, $l6);
$l6 = (namespace\__loadI64($l5 + 176));
$l4 = (namespace\__loadI32($l5 + 168));
if ((($l4 === 173))) { continue 1; }
namespace\__storeI32((namespace\f74(($l5 + 184) & 0xFFFFFFFF, 4, 1088746255)), $l4);
continue 1;
}
B17:
$l4 = (namespace\__loadI328U($l5 + 143));
namespace\f78(($l5 + 48) & 0xFFFFFFFF, 0, 0, 0, 28, $l7, 0, 2130320997);
namespace\__storeI64($l5 + 96, 0);
namespace\__storeI32($l5 + 92, 0);
namespace\__storeI64($l5 + 104, (namespace\__loadI64($l5 + 64)));
namespace\__storeI6432($l5 + 88, (namespace\__loadI64($l5 + 48)));
if (($l4 & 1)) { goto B180; }
F1925::run($l1, $l2, 0, $l7, ($l5 + 88) & 0xFFFFFFFF);
$l4 = ($l5 + 88) & 0xFFFFFFFF;
goto B15;
B180:
$l13 = (F79::run($l1, 32));
$t52 = namespace\__loadI32($l2);
$l14 = (($l6 < -6917529027641081856)) ? $l2 : $t52;
$l8 = ($l14 + 4294967295) & 0xFFFFFFFF;
$l9 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l9 === 0))) === 0))) { goto B195; }
$l4 = ($l5 + 88) & 0xFFFFFFFF;
goto B15;
B195:
$l6 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B202; }
if ((((namespace\__loadI328U((($l14 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF))) === 32))) { goto B201; }
$l4 = ($l8 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l6 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l10 = $l6;
if (((((int)(($l10 === 0))) === 0))) { goto B214; }
$l6 = 0;
goto B211;
B214:
$l6 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l3 = (namespace\__loadI328U($l4));
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
if ((($l3 !== 32))) { continue 1; }
break;
}
F119::run(($l5 + 72) & 0xFFFFFFFF, $l2, $l10);
$l6 = ((((F1019::run((namespace\__loadI32($l5 + 72)))) & 255) === 9)) ? $l6 : $l10;
B211:
F1925::run($l1, $l2, $l6, $l9, ($l5 + 88) & 0xFFFFFFFF);
$l9 = $l6;
continue 1;
B202:
namespace\f48(1065160498, 82);
namespace\__trap();
B201:
$l4 = (namespace\f74(($l5 + 88) & 0xFFFFFFFF, 28, 2130320997));
namespace\__storeI64($l4 + 4, 0);
namespace\__storeI32($l4, 32);
namespace\__storeI64($l4 + 12, 0);
namespace\__storeI3216($l4 + 26, 32768);
namespace\__storeI32($l4 + 22, 256);
namespace\__storeI3216($l4 + 20, $l13);
$l9 = $l6;
continue 1;
}
B16:
$l4 = ($l5 + 112) & 0xFFFFFFFF;
B15:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l0, (namespace\__loadI64($l4)));
$__bloodpdfEngineG0 = ($l5 + 208) & 0xFFFFFFFF;
}
}
