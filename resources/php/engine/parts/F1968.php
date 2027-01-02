<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1968 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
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
$l3 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\__zero24($l3 + 168);
$l4 = (namespace\__loadI32($l1 + 40));
$l5 = (namespace\__loadI64($l1 + 48));
$t2 = namespace\__loadI32($l1 + 64);
$l6 = (namespace\__loadI64($l1 + 72));
F729::run(($l3 + 148) & 0xFFFFFFFF, (($l6 === 0)) ? 1299584 : $t2, $l6, 1196643650);
if ((((namespace\__loadI328U($l3 + 148)) !== 1))) { goto B31; }
$l7 = (($l5 === 0)) ? 1299584 : $l4;
$t6 = namespace\__loadI32($l3 + 160);
$t7 = namespace\__loadI32($l3 + 164);
F1969::run(($l3 + 104) & 0xFFFFFFFF, $l7, $l5, $t6, $t7);
if ((((namespace\__loadI328U($l3 + 104)) !== 1))) { goto B39; }
$l8 = (namespace\__loadI64($l3 + 136));
$l6 = (namespace\__loadI64($l3 + 128));
$l9 = (namespace\__loadI64($l3 + 112));
namespace\__storeI32($l3 + 100, $l2);
F1970::run(($l3 + 72) & 0xFFFFFFFF, $l7, $l5, $l9, $l8, $l6, ($l3 + 100) & 0xFFFFFFFF, 1);
$l10 = (namespace\__loadI64($l3 + 80));
if (((((int)(($l10 === 0))) === 0))) { goto B51; }
if ((((namespace\__loadI64($l3 + 88)) === 0))) { goto B56; }
namespace\f80((namespace\__loadI6432U($l3 + 72)));
B56:
namespace\__zero24($l0);
goto B30;
B51:
$l6 = ((((16 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))) ? $l10 : 16) << (9 & 63);
$l6 = (((4096 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : 4096;
namespace\__storeI32($l3 + 68, (((256 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN))) ? 131072 : (((((($l6 ^ \PHP_INT_MIN) < (131072 ^ \PHP_INT_MIN))) ? $l6 : 131072) & 0xFFFFFFFF)));
$l11 = (namespace\__loadI64($l1 + 384));
$l9 = (namespace\__loadI6432U($l1 + 736));
$l12 = (namespace\__loadI32($l3 + 72));
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 128))) { goto B81; }
if ((($l13 !== $l11))) { goto B80; }
namespace\f48(1451774395, 55);
namespace\__trap();
B81:
if ((((namespace\__loadI64($l3 + 88)) === 0))) { goto B89; }
namespace\f80($l12);
B89:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l3 + 184)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l3 + 176)));
namespace\__storeI64($l0, (namespace\__loadI64($l3 + 168)));
goto B30;
B80:
$t28 = namespace\__loadI32($l1 + 376);
$l14 = ($l13 & 0xFFFFFFFF);
$l2 = (namespace\__loadI3216U((($t28 + (($l14 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
namespace\f70(($l3 + 24) & 0xFFFFFFFF, 0, 0, 0, 28, 2903548791);
$l6 = (namespace\__loadI64($l3 + 32));
$l4 = (namespace\__loadI32($l3 + 24));
namespace\__storeI64($l4 + 4, 0);
namespace\__storeI32($l4, $l14);
namespace\__storeI64($l4 + 12, 0);
$l14 = 0;
namespace\__storeI32($l4 + 22, 0);
namespace\__storeI3216($l4 + 20, $l2);
namespace\__storeI3216($l4 + 26, 0);
namespace\__storeI64($l3 + 48, 1);
namespace\__storeI32($l3 + 44, 0);
namespace\__storeI64($l3 + 56, $l6);
namespace\__storeI32($l3 + 40, $l4);
if ((($l2 === 0))) { goto B124; }
$t33 = namespace\__loadI6432U($l1 + 740);
$l15 = (\is_int($v64 = $t33 + $l9) ? $v64 : namespace\__add64($t33, $l9));
$l6 = $l10;
$l4 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B131; }
$t35 = namespace\__loadI3216U($l4);
F1929::run(($l3 + 8) & 0xFFFFFFFF, $l1, $l7, $l5, $l8, $l9, $l15, $t35, 0, 0, 0, 1, ($l3 + 68) & 0xFFFFFFFF, ($l3 + 40) & 0xFFFFFFFF);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l4 = ($l4 + 4) & 0xFFFFFFFF;
continue 1;
}
B131:
if ((((namespace\__loadI64($l3 + 48)) === 0))) { goto B29; }
$l4 = (namespace\__loadI32($l3 + 40));
$l14 = (namespace\__loadI3216U($l4 + 20));
if ((((namespace\__loadI64($l3 + 56)) === 0))) { goto B123; }
B124:
namespace\f80($l4);
B123:
$l4 = 0;
$l16 = $l14 & 65535;
if ((($l16 === $l2))) { goto B157; }
$t43 = namespace\__loadI3216U($l1 + 772);
$l4 = (($l16 < $t43)) ? $l14 : 0;
B157:
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
namespace\__storeI3216((namespace\f69(($l3 + 168) & 0xFFFFFFFF, 2, 2903548791)), $l4);
continue 1;
}
B39:
namespace\__zero24($l0);
goto B30;
B31:
namespace\__zero24($l0);
B30:
$__bloodpdfEngineG0 = ($l3 + 192) & 0xFFFFFFFF;
return;
B29:
namespace\f48(1451774395, 104);
namespace\__trap();
}
}
