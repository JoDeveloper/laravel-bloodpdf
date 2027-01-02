<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1802 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineG0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l8 = ($__bloodpdfEngineG0 - 368) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = 0;
$t0 = namespace\__loadI64($l0 + 2432);
$l10 = $l2;
if ((!(($l10 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B11; }
$l9 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B11:
F2143::run($l8, $l0, $l2, $l9, $l3, $l4, $l7);
if ((((namespace\__loadI64($l8)) !== 1))) { goto B25; }
$t6 = namespace\__loadI64($l8 + 8);
$l11 = \unpack('e', \pack('q', $t6))[1];
goto B24;
B25:
$l12 = (F2144::run($l0, $l2, $l9, $l7));
$t8 = namespace\__loadI64($l0 + 736);
if ((!(($l12 ^ \PHP_INT_MIN) < ($t8 ^ \PHP_INT_MIN)))) { goto B23; }
$l13 = (namespace\__loadI64($l0 + 2432));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B22; }
$l14 = (($l12 * 3152) & 0xFFFFFFFF);
$l15 = (namespace\__loadI32($l0 + 728));
$l16 = (namespace\__loadI32($l0 + 2424));
if ((((namespace\__loadI64($l0 + 2440)) !== 0))) { goto B47; }
namespace\__store24($l8 + 344, 0, $l13, $l16);
namespace\f579(($l8 + 344) & 0xFFFFFFFF, $l13, $l13, 3254106449);
$l16 = (namespace\__loadI32($l8 + 344));
$l13 = (namespace\__loadI64($l8 + 352));
namespace\__store24($l0 + 2424, (namespace\__loadI64($l8 + 360)), $l13, $l16);
B47:
$l14 = ($l15 + $l14) & 0xFFFFFFFF;
namespace\__storeI32((($l16 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l12);
$l16 = (namespace\__loadI328U($l0 + 5005));
namespace\__storeI328($l0 + 5005, ($l7 | $l16) & 1);
if (($l7 & 1)) { goto B74; }
$l11 = 0.0;
$l12 = 0;
if (($l6 & 1)) { goto B71; }
if (((((int)(((namespace\__loadF64($l14 + 2952)) <= (0.001)))) === 0))) { goto B71; }
if ((((namespace\__loadI328U((($l14 + 1488) & 0xFFFFFFFF))) === 0))) { goto B73; }
goto B71;
B74:
if ((((namespace\__loadI328U((($l14 + 1488) & 0xFFFFFFFF))) === 0))) { goto B89; }
$l11 = 0.0;
$l12 = 0;
goto B71;
B89:
if (($l6 & 1)) { goto B72; }
B73:
$l11 = 0.0;
$l12 = 0;
if (((F536::run(($l0 + 2496) & 0xFFFFFFFF, $l2, 1241832)) & 1)) { goto B71; }
if (((F1942::run($l0, $l2, $l14)) & 1)) { goto B71; }
B72:
$l12 = 1;
$l11 = (F1155::run($l0, $l1, $l2, $l14, $l3, $l6));
B71:
F1169::run(($l8 + 128) & 0xFFFFFFFF, $l0);
$l6 = (namespace\__loadI32($l0 + 4976));
namespace\__storeI32($l0 + 4976, $l2);
$l14 = (namespace\__loadI328U($l0 + 5002));
namespace\__storeI328($l0 + 5002, 1);
F508::run(($l8 + 16) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4, $l5, $l12, $l11);
namespace\__storeI328($l0 + 5002, $l14);
namespace\__storeI32($l0 + 4976, $l6);
F1180::run($l0, ($l8 + 128) & 0xFFFFFFFF);
$t36 = namespace\__loadI32($l8 + 240);
$t37 = namespace\__loadI64($l8 + 248);
$t38 = namespace\__loadI64($l8 + 256);
F1170::run($t36, $t37, $t38);
namespace\__storeI328($l0 + 5005, $l16);
$l13 = (namespace\__loadI64($l0 + 2432));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B21; }
$l1 = (namespace\__loadI32($l0 + 2424));
if ((((namespace\__loadI64($l0 + 2440)) !== 0))) { goto B135; }
namespace\__store24($l8 + 344, 0, $l13, $l1);
namespace\f579(($l8 + 344) & 0xFFFFFFFF, $l13, $l13, 3254106449);
$l1 = (namespace\__loadI32($l8 + 344));
$l10 = (namespace\__loadI64($l8 + 352));
namespace\__store24($l0 + 2424, (namespace\__loadI64($l8 + 360)), $l10, $l1);
B135:
namespace\__storeI32((($l1 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l9);
$l11 = (namespace\__loadF64($l8 + 40));
$t48 = namespace\__loadI32($l8 + 48);
$t49 = namespace\__loadI64($l8 + 56);
$t50 = namespace\__loadI64($l8 + 64);
namespace\f442($t48, $t49, $t50);
F2145::run($l0, $l2, $l9, $l3, $l4, $l7, $l11);
B24:
$__bloodpdfEngineG0 = ($l8 + 368) & 0xFFFFFFFF;
$s0 = $l11;
return $s0;
B23:
namespace\f48(1627053224, 25);
namespace\__trap();
B22:
namespace\f48(1627053224, 33);
namespace\__trap();
B21:
namespace\f48(1627053224, 133);
namespace\__trap();
}
}
