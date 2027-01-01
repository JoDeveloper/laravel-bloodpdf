<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F800 {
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
$l5 = ($__bloodpdfEngineG0 - 464) & 0xFFFFFFFF;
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
namespace\f78($l5, 0, 0, 0, 104, $l7, 0, 3972957859);
$l10 = (namespace\__loadI32($l5));
$l11 = (namespace\__loadI64($l5 + 16));
$l9 = $l7;
B34:
$l12 = ($l0 + 32) & 0xFFFFFFFF;
namespace\__store24($l5 + 440, $l11, 0, $l10);
$l13 = ($l4 + 1) & 0xFFFFFFFF;
$l14 = $l1 + (-0.05);
$l15 = $l1 + (0.5);
$l16 = (int)(($l4 > 15));
$l17 = (int)(($l4 < 16));
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === $l9))) { goto B60; }
namespace\__copy($__bloodpdfEngineM, ($l5 + 232) & 0xFFFFFFFF, ($l6 + (namespace\__mul32((($l7 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, 104);
if ((($l8 !== 0))) { goto B64; }
F310::run(($l5 + 232) & 0xFFFFFFFF);
B64:
namespace\__copy($__bloodpdfEngineM, ($l5 + 336) & 0xFFFFFFFF, ($l5 + 232) & 0xFFFFFFFF, 104);
$l11 = (namespace\__loadI64($l2 + 264));
$l0 = (namespace\__loadI32($l5 + 420));
if ((!(($l0 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B59; }
$l10 = (namespace\__loadI32($l2 + 256));
$l0 = (namespace\__loadI328U((((($l10 + ((($l0 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF)));
$l18 = (namespace\__loadF64($l5 + 360));
if (((((int)(($l18 >= (0.0)))) === 0))) { goto B81; }
if ((($l18 != (0.0)))) { goto B80; }
B81:
$l18 = 0.0;
B80:
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
if (((($l0 & 6) === 2))) { goto B58; }
$l19 = (namespace\__loadF64($l5 + 344));
if ((((F657::run(($l5 + 232) & 0xFFFFFFFF, $l2, 0)) <= $l15))) { goto B58; }
if (((((int)(($l19 >= $l14))) === 0))) { goto B99; }
namespace\f454($l3, ($l5 + 232) & 0xFFFFFFFF);
continue 1;
B99:
$l18 = $l18 + $l19;
if (($l16)) { goto B57; }
if (((((int)(($l18 <= $l15))) === 0))) { goto B57; }
if (((((F656::run(($l5 + 232) & 0xFFFFFFFF, $l2)) & 1) === 0))) { goto B57; }
namespace\__copy($__bloodpdfEngineM, ($l5 + 128) & 0xFFFFFFFF, ($l5 + 232) & 0xFFFFFFFF, 104);
F800::run(($l5 + 128) & 0xFFFFFFFF, $l1, $l2, $l3, $l13);
namespace\f454(($l5 + 440) & 0xFFFFFFFF, ($l5 + 128) & 0xFFFFFFFF);
continue 1;
B60:
$l7 = (namespace\__loadI64(0 + 1299160));
$l11 = $l7 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l11 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1)))) | ($l7 & -4294967296));
namespace\f154($l6, ($l6) ? ((($l8 === 0)) ? $l9 : 0) : $l9, $l8);
namespace\__storeI6432(0 + 1299160, $l7);
$t26 = namespace\__loadI32($l12);
$t27 = namespace\__loadI64($l12 + 8);
$t28 = namespace\__loadI64($l12 + 16);
namespace\f154($t26, $t27, $t28);
namespace\__storeI64($l12 + 16, (namespace\__loadI64($l5 + 456)));
namespace\__storeI64($l12 + 8, (namespace\__loadI64($l5 + 448)));
namespace\__storeI64($l12, (namespace\__loadI64($l5 + 440)));
$__bloodpdfEngineG0 = ($l5 + 464) & 0xFFFFFFFF;
return;
B59:
namespace\f48(1986478929, 12);
namespace\__trap();
B58:
namespace\f454(($l5 + 440) & 0xFFFFFFFF, ($l5 + 232) & 0xFFFFFFFF);
continue 1;
B57:
$l0 = (namespace\__loadI328U($l5 + 438));
if ((($l0 !== 3))) { goto B146; }
if ((($l18 > $l15))) { goto B145; }
B146:
$l20 = ($l11 & 0xFFFFFFFF);
$l21 = 0;
$l22 = ($l5 + 336) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l21 > 15))) { goto B143; }
if (((($l0 & 255) === 3))) { goto B143; }
$t37 = namespace\__loadI64($l22 + 40);
$l11 = (\is_int($v64 = $t37 + 1) ? $v64 : namespace\__add64($t37, 1));
$l0 = 84;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
if ((($l11 === 0))) { goto B143; }
$l23 = (namespace\__loadI32($l22 + 32));
$l4 = (namespace\__loadI32((($l23 + $l0) & 0xFFFFFFFF)));
if ((($l4 >= $l20))) { goto B144; }
$l0 = ($l0 + 104) & 0xFFFFFFFF;
if (((((namespace\__loadI328U((((($l10 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF))) & 6) === 2))) { continue 1; }
break;
}
$l21 = ($l21 + 1) & 0xFFFFFFFF;
$l22 = ((($l23 + $l0) & 0xFFFFFFFF) + 4294967108) & 0xFFFFFFFF;
$l0 = (namespace\__loadI328U($l22 + 102));
continue 1;
}
B145:
namespace\f454($l3, ($l5 + 232) & 0xFFFFFFFF);
continue 1;
B144:
namespace\f48(1543405892, 25);
namespace\__trap();
B143:
$t45 = namespace\__loadF64($l22 + 8);
$t46 = namespace\__loadF64($l22 + 24);
if (((((int)((($t45 + $t46) > $l15))) === 0))) { goto B196; }
namespace\f454($l3, ($l5 + 232) & 0xFFFFFFFF);
continue 1;
B196:
if ((($l17 === 0))) { goto B204; }
if (((((F656::run(($l5 + 232) & 0xFFFFFFFF, $l2)) & 1) === 0))) { goto B204; }
namespace\__copy($__bloodpdfEngineM, ($l5 + 24) & 0xFFFFFFFF, ($l5 + 232) & 0xFFFFFFFF, 104);
F800::run(($l5 + 24) & 0xFFFFFFFF, $l1, $l2, $l3, $l13);
namespace\f454(($l5 + 440) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF);
continue 1;
B204:
namespace\f454(($l5 + 440) & 0xFFFFFFFF, ($l5 + 232) & 0xFFFFFFFF);
continue 1;
}
}
}
