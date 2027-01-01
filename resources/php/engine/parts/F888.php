<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F888 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0;
$l2 = ($__bloodpdfEngineG0 - 512) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\f65(($l2 + 112) & 0xFFFFFFFF, $l1);
$l3 = (namespace\__loadI64($l2 + 128));
namespace\__storeI64($l2 + 504, $l3);
$l4 = (namespace\__loadI64($l2 + 120));
namespace\__storeI64($l2 + 496, $l4);
namespace\__storeI64($l2 + 488, (namespace\__loadI64($l2 + 112)));
if (((((($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $l4) !== 0))) { goto B20; }
$l1 = 0;
if ((($l3 < 1))) { goto B19; }
namespace\f64(($l2 + 488) & 0xFFFFFFFF);
goto B19;
B20:
F670::run(($l2 + 88) & 0xFFFFFFFF, ($l2 + 488) & 0xFFFFFFFF);
$l3 = (namespace\__loadI64($l2 + 104));
namespace\__storeI64($l2 + 480, $l3);
$l4 = (namespace\__loadI64($l2 + 96));
namespace\__storeI64($l2 + 472, $l4);
namespace\__storeI32($l2 + 468, (namespace\__loadI32($l2 + 92)));
$l1 = (namespace\__loadI32($l2 + 88));
namespace\__storeI32($l2 + 464, $l1);
if (((((($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $l4) !== 4))) { goto B41; }
if ((((namespace\__loadI32(((($l3 < -6917529027641081856)) ? (($l2 + 464) & 0xFFFFFFFF) : $l1))) !== 1701736302))) { goto B41; }
if ((($l3 < 1))) { goto B47; }
namespace\f64(($l2 + 464) & 0xFFFFFFFF);
B47:
if ((((namespace\__loadI64($l2 + 504)) < 1))) { goto B52; }
namespace\f64(($l2 + 488) & 0xFFFFFFFF);
B52:
namespace\__storeI328($l0 + 16, 0);
namespace\__storeI64($l0 + 8, 0);
$l1 = 1;
goto B19;
B41:
if (((namespace\f66(($l2 + 464) & 0xFFFFFFFF, 1244304)) & 1)) { goto B68; }
if (((namespace\f66(($l2 + 464) & 0xFFFFFFFF, 1235328)) & 1)) { goto B68; }
if (((namespace\f66(($l2 + 464) & 0xFFFFFFFF, 1235232)) & 1)) { goto B68; }
if (((namespace\f66(($l2 + 464) & 0xFFFFFFFF, 1235808)) & 1)) { goto B68; }
if (((namespace\f66(($l2 + 464) & 0xFFFFFFFF, 1235160)) & 1)) { goto B68; }
if (((namespace\f66(($l2 + 464) & 0xFFFFFFFF, 1235520)) & 1)) { goto B68; }
if (((namespace\f66(($l2 + 464) & 0xFFFFFFFF, 1235712)) & 1)) { goto B68; }
if (((namespace\f66(($l2 + 464) & 0xFFFFFFFF, 1235472)) & 1)) { goto B68; }
if (((namespace\f66(($l2 + 464) & 0xFFFFFFFF, 1235424)) & 1)) { goto B68; }
if (((namespace\f66(($l2 + 464) & 0xFFFFFFFF, 1235760)) & 1)) { goto B68; }
if (((((namespace\f66(($l2 + 464) & 0xFFFFFFFF, 1235136)) & 1) === 0))) { goto B67; }
B68:
if (((((namespace\f887(($l2 + 464) & 0xFFFFFFFF, 1244328)) & 1) === 0))) { goto B66; }
$l1 = (namespace\f66(($l2 + 464) & 0xFFFFFFFF, 1244304));
if ((($l3 < 1))) { goto B108; }
namespace\f64(($l2 + 464) & 0xFFFFFFFF);
B108:
if (((($l1 & 1) === 0))) { goto B114; }
$l3 = (namespace\__loadI64($l2 + 504));
$t43 = namespace\__loadI64($l2 + 496);
$l3 = (($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $t43;
$l4 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
if (((($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B65; }
namespace\f67(($l2 + 8) & 0xFFFFFFFF, ($l2 + 488) & 0xFFFFFFFF, 5, $l4);
$l3 = (namespace\__loadI64($l2 + 24));
$l4 = (namespace\__loadI64($l2 + 16));
$l1 = (namespace\__loadI32($l2 + 12));
$l5 = (namespace\__loadI32($l2 + 8));
if ((((namespace\__loadI64($l2 + 504)) < 1))) { goto B113; }
namespace\f64(($l2 + 488) & 0xFFFFFFFF);
goto B113;
B114:
$l3 = (namespace\__loadI64($l2 + 504));
$l4 = (namespace\__loadI64($l2 + 496));
$l1 = (namespace\__loadI32($l2 + 492));
$l5 = (namespace\__loadI32($l2 + 488));
B113:
namespace\__storeI64($l2 + 320, $l3);
namespace\__storeI64($l2 + 312, $l4);
namespace\__storeI32($l2 + 308, $l1);
namespace\__storeI32($l2 + 304, $l5);
$l1 = 0;
namespace\__storeI328($l2 + 280, 0);
namespace\__storeI328($l2 + 192, 0);
namespace\__fill($__bloodpdfEngineM, ($l2 + 328) & 0xFFFFFFFF, 0, 40);
namespace\__storeI64($l2 + 408, 0);
namespace\__storeI64($l2 + 400, 4618441417868443648);
namespace\__storeI64($l2 + 392, 4636737291354636288);
namespace\__storeI64($l2 + 384, 4636737291354636288);
namespace\__storeI64($l2 + 376, 4622945017495814144);
namespace\__storeI64($l2 + 368, 4622945017495814144);
namespace\__storeI64($l2 + 416, 0);
namespace\__storeI64($l2 + 440, 0);
namespace\__storeI64($l2 + 432, 4624971637328130867);
namespace\__storeI64($l2 + 424, 4624971637328130867);
namespace\__storeI64($l2 + 448, 0);
namespace\__storeI64($l2 + 453, 0);
F1002::run(($l2 + 160) & 0xFFFFFFFF, ($l2 + 192) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l2 + 160)) !== 1))) { goto B169; }
$l5 = (namespace\__loadI328U($l2 + 184));
$l6 = (namespace\__loadF64($l2 + 176));
$l7 = (namespace\__loadF64($l2 + 168));
F1746::run(($l2 + 192) & 0xFFFFFFFF);
$l3 = (namespace\__loadI64($l2 + 320));
$l4 = (namespace\__loadI64($l2 + 312));
$l8 = (namespace\__loadI64($l2 + 360));
F1003::run(($l2 + 192) & 0xFFFFFFFF);
if ((($l8 !== ((($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $l4)))) { goto B19; }
if (((($l5 & 1) === 0))) { goto B189; }
namespace\__storeI328($l0 + 16, 0);
namespace\__storeF64($l0 + 8, $l7);
$l1 = 1;
goto B19;
B189:
if ((($l7 != (0.0)))) { goto B19; }
$l1 = 1;
namespace\__storeI328($l0 + 16, 1);
namespace\__storeF64($l0 + 8, $l6);
goto B19;
B169:
F1003::run(($l2 + 192) & 0xFFFFFFFF);
goto B19;
B67:
if ((($l3 < 1))) { goto B63; }
goto B64;
B66:
if ((($l3 >= 1))) { goto B64; }
goto B63;
B65:
namespace\f45(1997463110, 80);
namespace\__trap();
B64:
namespace\f64(($l2 + 464) & 0xFFFFFFFF);
B63:
if (((((namespace\f887(($l2 + 488) & 0xFFFFFFFF, 1246584)) & 1) === 0))) { goto B222; }
$l3 = (namespace\__loadI64($l2 + 504));
$t71 = namespace\__loadI64($l2 + 496);
$l3 = (($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $t71;
$l4 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
if (((($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B221; }
namespace\f67(($l2 + 48) & 0xFFFFFFFF, ($l2 + 488) & 0xFFFFFFFF, 0, $l4);
$l3 = (namespace\__loadI64($l2 + 64));
namespace\__storeI64($l2 + 152, $l3);
namespace\__storeI64($l2 + 144, (namespace\__loadI64($l2 + 56)));
namespace\__storeI64($l2 + 136, (namespace\__loadI64($l2 + 48)));
if ((((namespace\__loadI64($l2 + 504)) < 1))) { goto B241; }
namespace\f64(($l2 + 488) & 0xFFFFFFFF);
B241:
F889::run(($l2 + 32) & 0xFFFFFFFF, ($l2 + 136) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l2 + 40));
$l4 = (namespace\__loadI64($l2 + 32));
if ((($l3 < 1))) { goto B252; }
namespace\f64(($l2 + 136) & 0xFFFFFFFF);
B252:
if ((($l4 !== 1))) { goto B220; }
$l1 = 1;
namespace\__storeI328($l0 + 16, 1);
namespace\__storeI64($l0 + 8, $l8);
goto B19;
B222:
F889::run(($l2 + 72) & 0xFFFFFFFF, ($l2 + 488) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l2 + 80));
$l3 = (namespace\__loadI64($l2 + 72));
if ((((namespace\__loadI64($l2 + 504)) < 1))) { goto B269; }
namespace\f64(($l2 + 488) & 0xFFFFFFFF);
B269:
if ((($l3 !== 1))) { goto B220; }
namespace\__storeI328($l0 + 16, 0);
namespace\__storeI64($l0 + 8, $l4);
$l1 = 1;
goto B19;
B221:
namespace\f45(1997463110, 147);
namespace\__trap();
B220:
$l1 = 0;
B19:
namespace\__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l2 + 512) & 0xFFFFFFFF;
}
}
