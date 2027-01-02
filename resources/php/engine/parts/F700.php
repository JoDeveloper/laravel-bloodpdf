<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F700 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$t0 = namespace\__loadF64($l0 + 8);
$t1 = namespace\__loadF64($l0 + 24);
$l3 = ($t0 + $t1) - $l2;
$l4 = (namespace\__loadI6416U($l0 + 104));
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === $l5))) { goto B14; }
$t4 = namespace\__loadI6432U($l0 + 100);
$l6 = (\is_int($v64 = $l5 + $t4) ? $v64 : namespace\__add64($l5, $t4));
$l7 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l5 = $l7;
$l8 = (F84::run($l1, $l6)) - $l2;
if ((($l3 > $l8))) { continue 1; }
$l5 = $l7;
if ((($l8 != $l8))) { continue 1; }
$l3 = (($l3 == $l8)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l8))[1]) & (\unpack('q', \pack('e', $l3))[1]))))[1]) : $l8;
$l5 = $l7;
continue 1;
}
B14:
$l6 = (namespace\__loadI64($l0 + 40));
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = namespace\__mul32((($l5 & 0xFFFFFFFF)), 112);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l5))) { goto B41; }
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l10 = ((namespace\__loadI32($l0 + 32)) + $l9) & 0xFFFFFFFF;
$l11 = ($l9 + 112) & 0xFFFFFFFF;
$l9 = $l11;
$l8 = (F700::run($l10, $l1, $l2));
if ((($l3 > $l8))) { continue 1; }
$l9 = $l11;
if ((($l8 != $l8))) { continue 1; }
break;
}
$l3 = (($l3 == $l8)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l8))[1]) & (\unpack('q', \pack('e', $l3))[1]))))[1]) : $l8;
continue 1;
B41:
break;
}
return $l3;
}
}
