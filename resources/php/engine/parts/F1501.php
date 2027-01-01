<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1501 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 32))) { goto B22; }
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l11 = 0;
$l12 = 0;
$l13 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l14 = ($l11 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l15 = $l14;
$l16 = $l11;
if ((($l1 === $l16))) { goto B34; }
if ((($l7 === $l16))) { goto B21; }
$l14 = ($l15 + 1) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
if (((namespace\__loadI328U((($l6 + $l15) & 0xFFFFFFFF))))) { continue 1; }
break;
}
if ((!(($l16 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B20; }
$l14 = ($l15 << (3 & 31)) & 0xFFFFFFFF;
$l17 = (namespace\__loadF64((($l0 + $l14) & 0xFFFFFFFF)));
$l13 = $l13 + $l17;
if (((namespace\__loadI328U((($l4 + $l15) & 0xFFFFFFFF))))) { continue 1; }
if ((!(($l16 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B19; }
if (((((int)(((namespace\__loadF64((($l2 + $l14) & 0xFFFFFFFF))) > ($l17 + (0.001))))) === 0))) { continue 1; }
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
continue 1;
B34:
break;
}
$l13 = $l8 - $l13;
if ((($l13 <= (0.001)))) { goto B22; }
if ((($l12 === 0))) { goto B22; }
$l18 = namespace\__fdiv($l13, (namespace\__u64tof($l12)));
$l11 = \unpack('q', \pack('e', $l18))[1];
$l16 = 0;
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l20 = ($l16 & 0xFFFFFFFF);
$l15 = ($l6 + $l20) & 0xFFFFFFFF;
$l14 = ($l4 + $l20) & 0xFFFFFFFF;
$l21 = ($l20 << (3 & 31)) & 0xFFFFFFFF;
$l20 = ($l0 + $l21) & 0xFFFFFFFF;
$l21 = ($l2 + $l21) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === $l16))) { goto B86; }
if ((($l7 === $l16))) { goto B18; }
if (((namespace\__loadI328U($l15)))) { goto B94; }
if ((!(($l16 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B17; }
if (((namespace\__loadI328U($l14)))) { goto B94; }
if ((!(($l16 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B16; }
$l17 = (namespace\__loadF64($l21));
$l13 = (namespace\__loadF64($l20));
if ((($l17 > ($l13 + (0.001))))) { goto B93; }
B94:
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
$l15 = ($l15 + 1) & 0xFFFFFFFF;
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$l20 = ($l20 + 8) & 0xFFFFFFFF;
$l21 = ($l21 + 8) & 0xFFFFFFFF;
continue 1;
B93:
break;
}
$l22 = $l18;
$l17 = $l17 - $l13;
if ((($l18 < $l17))) { goto B122; }
$l22 = $l18;
if ((($l17 != $l17))) { goto B122; }
if ((($l18 == $l17))) { goto B129; }
$l22 = $l17;
goto B122;
B129:
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l17))[1]) | $l11)))[1];
B122:
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
namespace\__storeF64($l20, $l22 + $l13);
$l19 = 1;
continue 1;
B86:
break;
}
if (($l19 & 1)) { continue 1; }
break;
}
B22:
return;
B21:
namespace\f48(514771232, 14);
namespace\__trap();
B20:
namespace\f48(514771232, 29);
namespace\__trap();
B19:
namespace\f48(514771232, 33);
namespace\__trap();
B18:
namespace\f48(514771232, 79);
namespace\__trap();
B17:
namespace\f48(514771232, 83);
namespace\__trap();
B16:
namespace\f48(514771232, 87);
namespace\__trap();
}
}
