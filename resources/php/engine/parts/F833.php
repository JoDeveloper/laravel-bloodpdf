<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F833 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l5 = ($__bloodpdfEngineG0 - 496) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = (namespace\__loadI32($l0 + 32));
namespace\__storeI64($l0 + 32, 0);
$l7 = (namespace\__loadI64($l0 + 40));
namespace\__storeI64($l0 + 40, 0);
$l8 = (namespace\__loadI64($l0 + 48));
namespace\__storeI64($l0 + 48, 0);
$l9 = 0;
$l10 = 0;
$l11 = 0;
if ((($l7 === 0))) { goto B34; }
namespace\f73($l5, 0, 0, 0, 112, $l7, 0, 3972957859);
$l10 = (namespace\__loadI32($l5));
$l11 = (namespace\__loadI64($l5 + 16));
$l9 = $l7;
B34:
$l12 = ($l0 + 32) & 0xFFFFFFFF;
namespace\__store24($l5 + 472, $l11, 0, $l10);
$l13 = ($l4 + 1) & 0xFFFFFFFF;
$l14 = $l1 + (-0.05);
$l15 = $l1 + (0.5);
$l16 = (int)(($l4 > 15));
$l17 = (int)(($l4 < 16));
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === $l9))) { goto B60; }
namespace\__copy($__bloodpdfEngineM, ($l5 + 248) & 0xFFFFFFFF, ($l6 + (namespace\__mul32((($l7 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF, 112);
if ((($l8 !== 0))) { goto B64; }
F424::run(($l5 + 248) & 0xFFFFFFFF);
B64:
namespace\__copy($__bloodpdfEngineM, ($l5 + 360) & 0xFFFFFFFF, ($l5 + 248) & 0xFFFFFFFF, 112);
$l11 = (namespace\__loadI64($l2 + 264));
$l0 = (namespace\__loadI32($l5 + 444));
if ((!(($l0 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B59; }
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l4 = (namespace\__loadI32($l2 + 256));
$l0 = (namespace\__loadI328U((($l4 + ((($l0 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3060));
if ((($l0 === 2))) { goto B58; }
$l18 = (namespace\__loadF64($l5 + 384));
if (((((int)(($l18 >= (0.0)))) === 0))) { goto B84; }
if ((($l18 != (0.0)))) { goto B83; }
B84:
$l18 = 0.0;
B83:
if ((($l0 === 3))) { goto B58; }
$l19 = (namespace\__loadF64($l5 + 368));
if ((((F680::run(($l5 + 248) & 0xFFFFFFFF, $l2, 0)) <= $l15))) { goto B58; }
if (((((int)(($l19 >= $l14))) === 0))) { goto B101; }
namespace\f439($l3, ($l5 + 248) & 0xFFFFFFFF);
continue 1;
B101:
$l18 = $l18 + $l19;
if (($l16)) { goto B57; }
if (((((int)(($l18 <= $l15))) === 0))) { goto B57; }
if (((((F679::run(($l5 + 248) & 0xFFFFFFFF, $l2)) & 1) === 0))) { goto B57; }
namespace\__copy($__bloodpdfEngineM, ($l5 + 136) & 0xFFFFFFFF, ($l5 + 248) & 0xFFFFFFFF, 112);
F833::run(($l5 + 136) & 0xFFFFFFFF, $l1, $l2, $l3, $l13);
namespace\f439(($l5 + 472) & 0xFFFFFFFF, ($l5 + 136) & 0xFFFFFFFF);
continue 1;
B60:
$l7 = (namespace\__loadI64(0 + 1299352));
$l11 = $l7 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l11 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1)))) | ($l7 & -4294967296));
namespace\f150($l6, ($l6) ? ((($l8 === 0)) ? $l9 : 0) : $l9, $l8);
namespace\__storeI6432(0 + 1299352, $l7);
$t27 = namespace\__loadI32($l12);
$t28 = namespace\__loadI64($l12 + 8);
$t29 = namespace\__loadI64($l12 + 16);
namespace\f150($t27, $t28, $t29);
namespace\__storeI64($l12 + 16, (namespace\__loadI64($l5 + 488)));
namespace\__storeI64($l12 + 8, (namespace\__loadI64($l5 + 480)));
namespace\__storeI64($l12, (namespace\__loadI64($l5 + 472)));
$__bloodpdfEngineG0 = ($l5 + 496) & 0xFFFFFFFF;
return;
B59:
namespace\f48(1986478929, 12);
namespace\__trap();
B58:
namespace\f439(($l5 + 472) & 0xFFFFFFFF, ($l5 + 248) & 0xFFFFFFFF);
continue 1;
B57:
$l0 = (namespace\__loadI328U($l5 + 466));
if ((($l0 !== 3))) { goto B148; }
if ((($l18 > $l15))) { goto B147; }
B148:
$l20 = ($l11 & 0xFFFFFFFF);
$l21 = 0;
$l22 = ($l5 + 360) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l21 > 15))) { goto B145; }
if (((($l0 & 255) === 3))) { goto B145; }
$t38 = namespace\__loadI64($l22 + 40);
$l11 = (\is_int($v64 = $t38 + 1) ? $v64 : namespace\__add64($t38, 1));
$l0 = 84;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
if ((($l11 === 0))) { goto B145; }
$l23 = (namespace\__loadI32($l22 + 32));
$l10 = (namespace\__loadI32((($l23 + $l0) & 0xFFFFFFFF)));
if ((($l10 >= $l20))) { goto B146; }
$l0 = ($l0 + 112) & 0xFFFFFFFF;
if (((((namespace\__loadI328U((($l4 + ((($l10 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3060)) & 6) === 2))) { continue 1; }
break;
}
$l21 = ($l21 + 1) & 0xFFFFFFFF;
$l22 = ((($l23 + $l0) & 0xFFFFFFFF) + 4294967100) & 0xFFFFFFFF;
$l0 = (namespace\__loadI328U($l22 + 106));
continue 1;
}
B147:
namespace\f439($l3, ($l5 + 248) & 0xFFFFFFFF);
continue 1;
B146:
namespace\f48(1543405892, 25);
namespace\__trap();
B145:
$t46 = namespace\__loadF64($l22 + 8);
$t47 = namespace\__loadF64($l22 + 24);
if (((((int)((($t46 + $t47) > $l15))) === 0))) { goto B198; }
namespace\f439($l3, ($l5 + 248) & 0xFFFFFFFF);
continue 1;
B198:
if ((($l17 === 0))) { goto B206; }
if (((((F679::run(($l5 + 248) & 0xFFFFFFFF, $l2)) & 1) === 0))) { goto B206; }
namespace\__copy($__bloodpdfEngineM, ($l5 + 24) & 0xFFFFFFFF, ($l5 + 248) & 0xFFFFFFFF, 112);
F833::run(($l5 + 24) & 0xFFFFFFFF, $l1, $l2, $l3, $l13);
namespace\f439(($l5 + 472) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF);
continue 1;
B206:
namespace\f439(($l5 + 472) & 0xFFFFFFFF, ($l5 + 248) & 0xFFFFFFFF);
continue 1;
}
}
}
