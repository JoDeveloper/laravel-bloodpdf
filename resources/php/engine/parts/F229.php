<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F229 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__bloodpdfEngineG0 - 384) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
if ((namespace\__ltu64(9218868437227405311, ((\unpack('q', \pack('e', $l1))[1]) & 9223372036854775807)))) { goto B11; }
$l4 = 0;
namespace\__storeI64($l2 + 376, 0);
$l5 = 0;
namespace\__fill($__bloodpdfEngineM, ($l2 + 120) & 0xFFFFFFFF, 0, 256);
namespace\__storeI64($l2 + 112, 256);
namespace\__storeI32($l2 + 104, ($l2 + 120) & 0xFFFFFFFF);
F2620::run(($l2 + 104) & 0xFFFFFFFF, ($l2 + 376) & 0xFFFFFFFF, $l1);
$l3 = 1097744;
$l6 = (namespace\__loadI64($l2 + 376));
if ((($l6 === 0))) { goto B23; }
if ((((256 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B28; }
if (((((F2603::run(($l2 + 120) & 0xFFFFFFFF, $l6)) & 1) === 0))) { goto B31; }
F701::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 120) & 0xFFFFFFFF, $l6, 4247633103);
$l6 = (namespace\__loadI64($l2 + 24));
$l4 = (namespace\__loadI64($l2 + 16));
$l5 = (namespace\__loadI32($l2 + 12));
$l3 = (namespace\__loadI32($l2 + 8));
goto B22;
B31:
F698::run(($l2 + 32) & 0xFFFFFFFF, ($l2 + 120) & 0xFFFFFFFF, $l6);
$l6 = (namespace\__loadI64($l2 + 48));
$l4 = (namespace\__loadI64($l2 + 40));
$l5 = (namespace\__loadI32($l2 + 36));
$l3 = (namespace\__loadI32($l2 + 32));
goto B22;
B28:
$l7 = (namespace\f268($l6, 1, 4285984495));
namespace\__storeI64($l2 + 88, $l6);
$l8 = ($l7 & 0xFFFFFFFF);
namespace\__storeI32($l2 + 80, $l8);
$l4 = 0;
namespace\__storeI64($l2 + 96, 0);
F2620::run(($l2 + 80) & 0xFFFFFFFF, ($l2 + 96) & 0xFFFFFFFF, $l1);
$l9 = (namespace\__loadI64($l2 + 96));
if ((($l9 !== 0))) { goto B65; }
namespace\f85($l7 & 4294967295);
goto B23;
B65:
$l4 = ((($l9 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l9 : $l6;
if (((F2603::run($l8, $l4)) & 1)) { goto B73; }
F698::run(($l2 + 56) & 0xFFFFFFFF, $l8, $l4);
$l6 = (namespace\__loadI64($l2 + 72));
$l4 = (namespace\__loadI64($l2 + 64));
$l5 = (namespace\__loadI32($l2 + 60));
$l3 = (namespace\__loadI32($l2 + 56));
namespace\f85($l7 & 4294967295);
goto B22;
B73:
$l3 = $l8;
goto B22;
B23:
$l6 = 0;
B22:
namespace\__storeI64($l0 + 24, $l6);
namespace\__storeI64($l0 + 16, $l4);
namespace\__storeI32($l0 + 12, $l5);
namespace\__storeI32($l0 + 8, $l3);
$l3 = 2;
B11:
namespace\__storeI328($l0, $l3);
$__bloodpdfEngineG0 = ($l2 + 384) & 0xFFFFFFFF;
}
}
