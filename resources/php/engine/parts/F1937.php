<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1937 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l1 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
namespace\f65(($l1 + 40) & 0xFFFFFFFF, $l0);
$l2 = (namespace\__loadI64($l1 + 56));
namespace\__storeI64($l1 + 80, $l2);
namespace\__storeI64($l1 + 72, (namespace\__loadI64($l1 + 48)));
namespace\__storeI64($l1 + 64, (namespace\__loadI64($l1 + 40)));
F884::run(($l1 + 16) & 0xFFFFFFFF, ($l1 + 64) & 0xFFFFFFFF);
$l3 = (namespace\__loadI64($l1 + 32));
$l4 = (namespace\__loadI64($l1 + 24));
$l5 = (namespace\__loadI32($l1 + 20));
$l0 = (namespace\__loadI32($l1 + 16));
if ((($l2 < 1))) { goto B27; }
namespace\f64(($l1 + 64) & 0xFFFFFFFF);
B27:
namespace\__storeI32($l1 + 92, $l5);
namespace\__storeI64($l1 + 104, $l3);
namespace\__storeI64($l1 + 96, $l4);
namespace\__storeI32($l1 + 88, $l0);
$l5 = (int)(($l3 < -6917529027641081856));
$l4 = namespace\__add64((($l5) ? (((($l3 >> 56) & 255)) & 31) : $l4), -4);
if ((((2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B37; }
$l0 = ($l5) ? (($l1 + 88) & 0xFFFFFFFF) : $l0;
$t9 = ($l4 & 0xFFFFFFFF);
if ($t9 === 0) { goto B43; } elseif ($t9 === 1) { goto B37; } elseif ($t9 === 2) { goto B44; } else { goto B43; }
B44:
if (((namespace\f21($l0, 1055962, 6)))) { goto B37; }
$l4 = 26214401;
if ((($l3 < 1))) { goto B36; }
namespace\f64(($l1 + 88) & 0xFFFFFFFF);
goto B36;
B43:
if ((((namespace\__loadI32($l0)) !== 1684828002))) { goto B37; }
$l4 = 45875201;
if ((($l3 < 1))) { goto B36; }
namespace\f64(($l1 + 88) & 0xFFFFFFFF);
goto B36;
B37:
F887::run($l1, ($l1 + 88) & 0xFFFFFFFF);
$l6 = (namespace\__loadI64($l1 + 8));
$l2 = (namespace\__loadI64($l1));
if ((($l3 < 1))) { goto B71; }
namespace\f64(($l1 + 88) & 0xFFFFFFFF);
B71:
$l4 = 0;
if ((($l2 !== 1))) { goto B36; }
$l7 = \unpack('e', \pack('q', $l6))[1];
if (((((int)(($l7 >= (1.0)))) === 0))) { goto B36; }
if (((((int)(($l7 <= (1000.0)))) === 0))) { goto B36; }
if (((((int)(($l7 < (100.0)))) === 0))) { goto B84; }
$l4 = 6553601;
goto B36;
B84:
if (((((int)(($l7 > (900.0)))) === 0))) { goto B90; }
$l4 = 58982401;
goto B36;
B90:
$l7 = $l7 + (0.5);
$l4 = ((((($l7 != $l7)) ? 0 : (namespace\__sat_u32((namespace\__fmin((namespace\__fmax($l7, (0.0))), (65535.0))))))) << (16 & 63)) | 1;
B36:
$__bloodpdfEngineG0 = ($l1 + 112) & 0xFFFFFFFF;
return $l4;
}
}
