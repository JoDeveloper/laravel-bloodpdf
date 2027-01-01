<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2358 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F887::run($l4, $l1);
$l5 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l4 + 40, $l5);
$l6 = (namespace\__loadI64($l4 + 8));
namespace\__storeI64($l4 + 32, $l6);
namespace\__storeI32($l4 + 28, (namespace\__loadI32($l4 + 4)));
$l7 = (namespace\__loadI32($l4));
namespace\__storeI32($l4 + 24, $l7);
$l8 = 0;
$l6 = namespace\__add64(((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l6), -3);
if ((((3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B23; }
$l9 = ($l0 + 8) & 0xFFFFFFFF;
$t5 = ($l6 & 0xFFFFFFFF);
if ($t5 === 0) { goto B29; } elseif ($t5 === 1) { goto B31; } elseif ($t5 === 2) { goto B30; } elseif ($t5 === 3) { goto B28; } else { goto B29; }
B31:
if (((($l2 & 1) === 0))) { goto B23; }
if ((((namespace\__loadI32(((($l5 < -6917529027641081856)) ? (($l4 + 24) & 0xFFFFFFFF) : $l7))) !== 1952867692))) { goto B23; }
if ((($l5 < 1))) { goto B40; }
namespace\f64(($l4 + 24) & 0xFFFFFFFF);
B40:
namespace\__storeI64($l9, 0);
namespace\__storeI328($l0 + 24, 2);
namespace\__storeI64($l9 + 8, 0);
namespace\__storeI328($l0, 1);
goto B22;
B30:
$l7 = (namespace\f21((($l5 < -6917529027641081856)) ? (($l4 + 24) & 0xFFFFFFFF) : $l7, 1051772, 5));
if (((($l2 & 1) === 0))) { goto B23; }
if (($l7)) { goto B23; }
if ((($l5 < 1))) { goto B57; }
namespace\f64(($l4 + 24) & 0xFFFFFFFF);
B57:
namespace\__storeI64($l0 + 16, 4636737291354636288);
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI328($l0 + 24, 2);
namespace\__storeI328($l0, 1);
goto B22;
B29:
$l7 = (namespace\f21((($l5 < -6917529027641081856)) ? (($l4 + 24) & 0xFFFFFFFF) : $l7, 1054413, 3));
if (($l2 & 1)) { goto B23; }
if (($l7)) { goto B23; }
if ((($l5 < 1))) { goto B74; }
namespace\f64(($l4 + 24) & 0xFFFFFFFF);
B74:
namespace\__storeI64($l9, 0);
namespace\__storeI328($l0 + 24, 2);
namespace\__storeI64($l9 + 8, 0);
namespace\__storeI328($l0, 1);
goto B22;
B28:
$l8 = (($l5 < -6917529027641081856)) ? (($l4 + 24) & 0xFFFFFFFF) : $l7;
$l7 = (namespace\f21($l8, 1055378, 6));
if (($l2 & 1)) { goto B88; }
if (($l7)) { goto B88; }
if ((($l5 < 1))) { goto B93; }
namespace\f64(($l4 + 24) & 0xFFFFFFFF);
B93:
namespace\__storeI64($l0 + 16, 4636737291354636288);
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI328($l0 + 24, 2);
namespace\__storeI328($l0, 1);
goto B22;
B88:
$l8 = (int)(((namespace\f21($l8, 1053811, 6)) === 0));
B23:
if ((($l5 < 1))) { goto B107; }
namespace\f64(($l4 + 24) & 0xFFFFFFFF);
B107:
if ((($l8 === 0))) { goto B112; }
namespace\__storeI64($l0 + 16, 4632233691727265792);
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI328($l0 + 24, 2);
namespace\__storeI328($l0, 1);
goto B22;
B112:
$t25 = namespace\__loadF64($l3);
$t26 = namespace\__loadF64($l3 + 8);
$t27 = namespace\__loadF64($l3 + 16);
$t28 = namespace\__loadF64($l3 + 24);
F1088::run($l0, $l1, $t25, $t26, $t27, $t28);
B22:
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
}
}
