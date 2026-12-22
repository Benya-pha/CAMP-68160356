<!DOCTYPE html>
<html>
    <head>
        <title>workshop#css-JS</title>
        <!-- meta -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <!-- bootstsap -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
        <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="{{ asset('css/mycss.css') }}">
    </head>

    <body>
        <div class = "container">
                <div class = "workshop">
                    <h1>
                        <span class="W">W</span>
                        <span class="ORKSHOP">ORKSHOP</span>
                        <span class='HTML-FORM'>
                            <span class="HTM"># HTM</span>
                            <span class="L">L</span>
                            <span class="FO">- FO</span>
                            <span class="R">R</span>
                            <span class="M">M</span>
                        </span>
                    </h1>
                    <!-- <img src="/workshop.png" alt="workshop"> -->
                </div>

                <div class = "form">
                    <form>
                        <table>
                            <tr>
                                <td>NAME*</td>
                                <td><input type="text" name="name"></td>
                            </tr>

                            <tr>
                                <td>SURNAME*</td>
                                <td><input type="text" name="surname"></td>
                            </tr>

                            <tr>
                                <td>BIRTHDAY</td>
                                <td><input type="date" name="birthday"></td>
                            </tr>

                            <tr>
                                <td>AGE*</td>
                                <td><input type="text" name="age"></td>
                            </tr>

                            <tr>
                                <td>GENDER*</td>
                                <td>
                                    <input type="radio" name="gender" value="men">ชาย
                                    <input type="radio" name="gender" value="women">หญิง
                                </td>
                            </tr>

                            <tr>
                                <td>PHOTO</td>
                                <td><input type="file" name="photo"></td>
                            </tr>

                            <tr>
                                <td>ADDRESS*</td>
                                <td><textarea rows="2" name="address" autocomplete="street-address"></textarea></td>
                            </tr>

                            <tr>
                                <td>FAV COLOR</td>
                                <td>
                                    <select>
                                        <option value="red">แดง</option>
                                        <option value="orange">ส้ม</option>
                                        <option value="green">เขียว</option>
                                        <option value="blue">น้ำเงิน</option>
                                    </select>
                                </td>
                            </tr>

                            <tr>
                                <td>FAV SONG</td>
                                <td>
                                    <input type="radio" name="song" value="women">เพื่อชีวิต
                                    <input type="radio" name="song" value="men">ลูกทุ่ง
                                    <input type="radio" name="song" value="women">อื่นๆ
                                </td>
                            </tr>
                        </table>
                            <input type="checkbox" name="accept"> AGREE TO TERMS AND CONDITIONS*
                            <br>
                            <input type="reset" name="reset">
                            <input type="submit" name="submit">
                    </form>
                </div>
        </div>
    </body>
</html>
