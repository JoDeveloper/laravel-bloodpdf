<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F847 {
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
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l5 = ($__bloodpdfEngineG0 - 256) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l1 = ($l1 + 149) & 0xFFFFFFFF;
$t0 = F443::run($l0);
$t1 = namespace\__loadF64($l0 + 3368);
$l6 = ($t0 + $t1) - $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B27; }
$t3 = namespace\__loadI64((($l1 + 4294967259) & 0xFFFFFFFF));
if ((!(($l3 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN)))) { goto B32; }
$l7 = ($l1 + 4294967295) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l7)))) { goto B32; }
$l8 = (namespace\__loadI64($l0 + 2872));
$l9 = (namespace\__loadI32((($l1 + 4294967291) & 0xFFFFFFFF)));
$l10 = $l9;
if ((!(($l10 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B40; }
$l11 = (namespace\__loadI64((($l1 + 4294967275) & 0xFFFFFFFF)));
$l12 = (namespace\__loadI32($l0 + 2864));
$l9 = (($l9 * 920) & 0xFFFFFFFF);
$l13 = ($l12 + $l9) & 0xFFFFFFFF;
$l14 = (namespace\__loadI64($l13 + 600));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B40; }
$l15 = (namespace\__loadI64((($l1 + 4294967283) & 0xFFFFFFFF)));
$l16 = (namespace\__loadI32($l13 + 592));
$l13 = namespace\__mul32((($l11 & 0xFFFFFFFF)), 112);
$l17 = ($l16 + $l13) & 0xFFFFFFFF;
$t16 = namespace\__loadI64($l17 + 40);
if ((!(($l15 ^ \PHP_INT_MIN) < ($t16 ^ \PHP_INT_MIN)))) { goto B40; }
$t18 = namespace\__loadI32($l17 + 32);
$l17 = namespace\__mul32((($l15 & 0xFFFFFFFF)), 112);
$t19 = namespace\__loadF64((($t18 + $l17) & 0xFFFFFFFF) + 8);
$l4 = $l6 - $t19;
if (((((int)(($l4 >= (0.0)))) === 0))) { goto B68; }
if ((($l4 != (0.0)))) { goto B67; }
B68:
$l4 = 0.0;
B67:
$l18 = (namespace\__loadI328U($l1));
F703::run(($l5 + 8) & 0xFFFFFFFF, 11, 0);
if ((((namespace\__loadI64($l0 + 2880)) !== 0))) { goto B83; }
namespace\__store24($l5 + 232, 0, $l8, $l12);
F619::run(($l5 + 232) & 0xFFFFFFFF, $l8, $l8, 39660645);
$l12 = (namespace\__loadI32($l5 + 232));
$l8 = (namespace\__loadI64($l5 + 240));
namespace\__store24($l0 + 2864, (namespace\__loadI64($l5 + 248)), $l8, $l12);
$l16 = ($l12 + $l9) & 0xFFFFFFFF;
$l14 = (namespace\__loadI64($l16 + 600));
$l16 = (namespace\__loadI32($l16 + 592));
B83:
if ((!(($l11 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B26; }
$l12 = ($l12 + $l9) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l12 + 608)) !== 0))) { goto B109; }
namespace\__store24($l5 + 232, 0, $l14, $l16);
namespace\f528(($l5 + 232) & 0xFFFFFFFF, $l14, $l14, 39660645);
$l16 = (namespace\__loadI32($l5 + 232));
$l8 = (namespace\__loadI64($l5 + 240));
namespace\__store24($l12 + 592, (namespace\__loadI64($l5 + 248)), $l8, $l16);
B109:
$l12 = ($l16 + $l13) & 0xFFFFFFFF;
$l8 = (namespace\__loadI64($l12 + 40));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B25; }
$l16 = (namespace\__loadI32($l12 + 32));
if ((((namespace\__loadI64($l12 + 48)) !== 0))) { goto B136; }
namespace\__store24($l5 + 232, 0, $l8, $l16);
namespace\f528(($l5 + 232) & 0xFFFFFFFF, $l8, $l8, 39660645);
$l16 = (namespace\__loadI32($l5 + 232));
$l8 = (namespace\__loadI64($l5 + 240));
namespace\__store24($l12 + 32, (namespace\__loadI64($l5 + 248)), $l8, $l16);
B136:
$l12 = ($l16 + $l17) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l5 + 120) & 0xFFFFFFFF, $l12, 112);
namespace\__copy($__bloodpdfEngineM, $l12, ($l5 + 8) & 0xFFFFFFFF, 112);
F805::run($l0, ($l5 + 120) & 0xFFFFFFFF, $l18, 0, $l4);
$l8 = (namespace\__loadI64($l0 + 2872));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B24; }
$l12 = (namespace\__loadI32($l0 + 2864));
$l10 = (namespace\__loadI64((($l12 + $l9) & 0xFFFFFFFF) + 600));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B23; }
if ((((namespace\__loadI64($l0 + 2880)) !== 0))) { goto B169; }
namespace\__store24($l5 + 232, 0, $l8, $l12);
F619::run(($l5 + 232) & 0xFFFFFFFF, $l8, $l8, 39660645);
$l12 = (namespace\__loadI32($l5 + 232));
$l10 = (namespace\__loadI64($l5 + 240));
namespace\__store24($l0 + 2864, (namespace\__loadI64($l5 + 248)), $l10, $l12);
$l10 = (namespace\__loadI64((($l12 + $l9) & 0xFFFFFFFF) + 600));
B169:
if ((!(($l11 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B22; }
$l9 = ($l12 + $l9) & 0xFFFFFFFF;
$l12 = (namespace\__loadI32($l9 + 592));
if ((((namespace\__loadI64($l9 + 608)) !== 0))) { goto B195; }
namespace\__store24($l5 + 232, 0, $l10, $l12);
namespace\f528(($l5 + 232) & 0xFFFFFFFF, $l10, $l10, 39660645);
$l12 = (namespace\__loadI32($l5 + 232));
$l10 = (namespace\__loadI64($l5 + 240));
namespace\__store24($l9 + 592, (namespace\__loadI64($l5 + 248)), $l10, $l12);
B195:
$l9 = ($l12 + $l13) & 0xFFFFFFFF;
$l10 = (namespace\__loadI64($l9 + 40));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B21; }
$l13 = (namespace\__loadI32($l9 + 32));
if ((((namespace\__loadI64($l9 + 48)) !== 0))) { goto B221; }
namespace\__store24($l5 + 232, 0, $l10, $l13);
namespace\f528(($l5 + 232) & 0xFFFFFFFF, $l10, $l10, 39660645);
$l13 = (namespace\__loadI32($l5 + 232));
$l10 = (namespace\__loadI64($l5 + 240));
namespace\__store24($l9 + 32, (namespace\__loadI64($l5 + 248)), $l10, $l13);
B221:
$l9 = ($l13 + $l17) & 0xFFFFFFFF;
$t70 = namespace\__loadI32((($l9 + 32) & 0xFFFFFFFF));
$t71 = namespace\__loadI64((($l9 + 40) & 0xFFFFFFFF));
$t72 = namespace\__loadI64((($l9 + 48) & 0xFFFFFFFF));
namespace\f442($t70, $t71, $t72);
namespace\__copy($__bloodpdfEngineM, $l9, ($l5 + 120) & 0xFFFFFFFF, 112);
B40:
namespace\__storeI328($l1, 0);
namespace\__storeI328($l7, 1);
B32:
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l1 = ($l1 + 152) & 0xFFFFFFFF;
continue 1;
}
B27:
$__bloodpdfEngineG0 = ($l5 + 256) & 0xFFFFFFFF;
return;
B26:
namespace\f48(19830322, 96);
namespace\__trap();
B25:
namespace\f48(19830322, 96);
namespace\__trap();
B24:
namespace\f48(19830322, 118);
namespace\__trap();
B23:
namespace\f48(19830322, 118);
namespace\__trap();
B22:
namespace\f48(19830322, 117);
namespace\__trap();
B21:
namespace\f48(19830322, 117);
namespace\__trap();
}
}
