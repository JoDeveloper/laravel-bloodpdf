<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1018 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l3 = 0;
$l4 = 0;
$l6 = 0;
$l3 = 0;
$l4 = 0;
$l5 = $l2 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = ($l0 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 !== $l4))) { goto B14; }
$s0 = 0;
return $s0;
B14:
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l6 = (namespace\__loadI32($l2));
if ((((($l6 + 4294959002) & 0xFFFFFFFF) < 3))) { goto B23; }
if ((($l6 !== 8297))) { goto B21; }
if ((($l3 === 0))) { goto B22; }
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
continue 2;
B23:
$l3 = ($l3 + 1) & 0xFFFFFFFF;
if (($l3)) { continue 2; }
namespace\f45(1063191947, 25);
namespace\__trap();
B22:
$l3 = 0;
if ((($l5 === 0))) { continue 2; }
goto B8;
B21:
$l2 = ($l2 + 4) & 0xFFFFFFFF;
if (($l3)) { continue 1; }
break;
}
$l3 = 255;
$l2 = (F1019::run($l6)) & 255;
if ((($l2 === 1))) { goto B8; }
$l3 = 0;
if (((($l2 & 30) !== 2))) { continue 1; }
break;
}
$s0 = 1;
return $s0;
B8:
return $l3;
}
}
