<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>6816035 Profile</title>
        <link rel="stylesheet" href="{{ asset('css/mycss.css') }}">
    </head>
    <body>
        <h1>workshop # html-form</h1>
        <form>
            <table>
                <tr>
                   <td>ชื่อ</td>
                   <td><input type="text" name="name"></td>
                </tr>

                <tr>
                   <td>สกุล</td>
                   <td><input type="text" name="sername"></td>
                </tr>

                <tr>
                   <td>วัน/เดือน/ปีเกิด</td>
                   <td><input type="date" name="birthday"></td>
                </tr>

                <tr>
                   <td>อายุ</td>
                   <td><input type="text" name="age"></td>
                </tr>

                <tr>
                   <td>เพศ</td>
                   <td>
                    <input type="radio" name="gender" value="men">ชาย
                    <input type="radio" name="gender" value="women">หญิง
                   </td>
                </tr>

                <tr>
                   <td>รูป</td>
                   <td><input type="file" name="photo"></td>
                </tr>

                <tr>
                   <td>ที่อยู่</td>
                   <td><textarea rows="5" name="address" autocomplete="street-address"></textarea></td>
                </tr>

                <tr>
                   <td>สีที่ชอบ</td>
                   <td>
                    <select>
                        <option value="red">แดง</option>
                        <option value="orange">ส้ม</option>
                        <option value="green">เขียว</option>
                   </td>
                </tr>

                <tr>
                   <td>แนวเพลงที่ชอบ</td>
                   <td>
                    <input type="radio" name="song" value="women">เพื่อชีวิต
                    <input type="radio" name="song" value="men">ลูกทุ่ง
                    <input type="radio" name="song" value="women">อื่นๆ
                   </td>
                </tr>
            </table>
        </form>
        <br>
        <input type="checkbox" name="accept"></td> ยินยอมให้เก็บข้อมูล
        <br>
        <input type="reset" name="reset"></td>
        &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp
        <input type="submit" name="submit"></td>

    </body>
</html>
