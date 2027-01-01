<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2488 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
if (($l5 & 1)) { goto B15; }
if (((($l3 & 255) === 0))) { goto B15; }
$l10 = (namespace\__loadI64($l2 + 40));
if ((($l10 === 0))) { goto B15; }
$t4 = namespace\__loadI64($l0 + 736);
if ((!(($l4 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B14; }
$l11 = 0.0;
$l5 = ((namespace\__loadI32($l0 + 728)) + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l5 + 1488)) !== 1))) { goto B28; }
$l11 = 0.0;
$l12 = (namespace\__loadF64($l5 + 1472));
if (((((int)(($l12 >= (0.0)))) === 0))) { goto B28; }
$l11 = $l12;
if ((($l12 != (0.0)))) { goto B28; }
$l11 = 0.0;
B28:
if ((((namespace\__loadI328U($l5 + 1560)) !== 1))) { goto B44; }
$l12 = (namespace\__loadF64($l5 + 1544));
if ((($l11 > $l12))) { goto B44; }
if ((($l12 != $l12))) { goto B44; }
if ((($l11 == $l12))) { goto B54; }
$l11 = $l12;
goto B44;
B54:
$l11 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l12))[1]) & (\unpack('q', \pack('e', $l11))[1]))))[1];
B44:
$l12 = (namespace\__loadF64($l2 + 24));
if ((($l11 <= ($l12 + (0.01))))) { goto B15; }
$l13 = 0;
namespace\f78(($l9 + 24) & 0xFFFFFFFF, 0, 0, 0, 8, $l10, 0, 2620178107);
namespace\__storeI64($l9 + 112, 0);
namespace\__storeI32($l9 + 108, 0);
namespace\__storeI64($l9 + 120, (namespace\__loadI64($l9 + 40)));
namespace\__storeI6432($l9 + 104, (namespace\__loadI64($l9 + 24)));
namespace\f78($l9, 0, 0, 0, 24, $l10, 0, 2620178107);
namespace\__storeI64($l9 + 88, 0);
namespace\__storeI32($l9 + 84, 0);
namespace\__storeI64($l9 + 96, (namespace\__loadI64($l9 + 16)));
namespace\__storeI6432($l9 + 80, (namespace\__loadI64($l9)));
$l3 = ((namespace\__loadI32($l2 + 32)) + 24) & 0xFFFFFFFF;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l13))) { goto B84; }
$t26 = namespace\__loadF64($l3);
F949::run(($l9 + 104) & 0xFFFFFFFF, $t26);
if (((($l13 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B92; }
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l4 = 0;
goto B91;
B92:
namespace\__storeI32($l9 + 72, (namespace\__loadI32((($l6 + 18) & 0xFFFFFFFF))));
namespace\__storeI3216($l9 + 76, (namespace\__loadI3216U((($l6 + 22) & 0xFFFFFFFF))));
$l4 = (namespace\__loadI328U((($l6 + 17) & 0xFFFFFFFF)));
$l15 = (namespace\__loadI328U((($l6 + 16) & 0xFFFFFFFF)));
$l17 = (namespace\__loadI64((($l6 + 8) & 0xFFFFFFFF)));
$l16 = (namespace\__loadI64($l6));
B91:
$l5 = (namespace\f74(($l9 + 80) & 0xFFFFFFFF, 24, 2620178107));
namespace\__storeI328($l5 + 17, $l4);
namespace\__storeI328($l5 + 16, $l15);
namespace\__storeI64($l5 + 8, $l17);
namespace\__storeI64($l5, $l16);
namespace\__storeI32($l5 + 18, (namespace\__loadI32($l9 + 72)));
namespace\__storeI3216($l5 + 22, (namespace\__loadI3216U($l9 + 76)));
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l3 = ($l3 + 104) & 0xFFFFFFFF;
$l6 = ($l6 + 24) & 0xFFFFFFFF;
$l14 = namespace\__add64($l14, ((($l4 ^ 4294967295) & 1)));
continue 1;
}
B84:
$l18 = 0.0;
$l12 = $l11 - $l12;
$l11 = $l11 - ((((1 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? ($l8 * (namespace\__u64tof(((\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1)))))) : (0.0));
if (((((int)(($l11 >= (0.0)))) === 0))) { goto B133; }
$l18 = $l11;
if ((($l11 != (0.0)))) { goto B133; }
$l18 = 0.0;
B133:
$l6 = (namespace\__loadI32($l9 + 104));
$l13 = (namespace\__loadI64($l9 + 112));
$l5 = (namespace\__loadI32($l9 + 80));
$l7 = (namespace\__loadI64($l9 + 88));
F957::run(($l9 + 48) & 0xFFFFFFFF, (($l13 === 0)) ? 1299392 : $l6, $l13, (($l7 === 0)) ? 1299392 : $l5, $l7, $l12, 1, $l18);
if ((((namespace\__loadI64($l9 + 96)) === 0))) { goto B151; }
namespace\f85($l5);
B151:
if ((((namespace\__loadI64($l9 + 120)) === 0))) { goto B157; }
namespace\f85($l6);
B157:
$l6 = (namespace\__loadI32($l9 + 48));
$l13 = (namespace\__loadI64($l9 + 56));
$t49 = F958::run($l0, $l1, $l2, (($l13 === 0)) ? 1299392 : $l6, $l13, 0);
if ((((namespace\__loadI64($l9 + 64)) === 0))) { goto B15; }
namespace\f85($l6);
B15:
$__bloodpdfEngineG0 = ($l9 + 128) & 0xFFFFFFFF;
return;
B14:
namespace\f48(1310089053, 14);
namespace\__trap();
}
}
