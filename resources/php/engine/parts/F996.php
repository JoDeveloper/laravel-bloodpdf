<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F996 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
if ((!(($l5 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B10; }
if ((!(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B13; }
$l7 = ((($l5 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l8 = (namespace\__loadF64((($l1 + $l7) & 0xFFFFFFFF)));
$t3 = namespace\__loadF64((($l3 + $l7) & 0xFFFFFFFF));
$l9 = $l8 + $t3;
$l10 = ($l1 + 8) & 0xFFFFFFFF;
$l11 = ($l3 + 8) & 0xFFFFFFFF;
$l12 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l4 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = ((($l5 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l3 = ($l10 + $l1) & 0xFFFFFFFF;
$l7 = ($l11 + $l1) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l13 = $l8;
$l1 = $l7;
$l2 = $l5;
$l5 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B38; }
if ((($l4 === $l2))) { goto B37; }
if ((($l12 === $l2))) { goto B36; }
$l14 = (namespace\__loadF64($l3));
if ((($l13 < $l14))) { goto B35; }
if ((($l14 != $l14))) { goto B35; }
$l8 = $l14;
if ((($l13 != $l14))) { goto B34; }
$l8 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) | (\unpack('q', \pack('e', $l13))[1]))))[1];
goto B34;
B38:
namespace\__storeF64($l0 + 8, $l9);
namespace\__storeF64($l0, $l13);
return;
B37:
namespace\f48(391204725, 23);
namespace\__trap();
B36:
namespace\f48(391204725, 34);
namespace\__trap();
B35:
$l8 = $l13;
B34:
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l7 = ($l1 + 8) & 0xFFFFFFFF;
$t11 = namespace\__loadF64($l1);
$l14 = $l14 + $t11;
if ((($l9 > $l14))) { continue 1; }
if ((($l14 != $l14))) { continue 1; }
break;
}
$l9 = (($l9 == $l14)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) & (\unpack('q', \pack('e', $l9))[1]))))[1]) : $l14;
continue 1;
}
B13:
namespace\f48(391204725, 9);
namespace\__trap();
B10:
namespace\f48(391204725, 1);
namespace\__trap();
}
}
