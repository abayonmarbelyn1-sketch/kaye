import StudentController from './StudentController'
import Settings from './Settings'
const Controllers = {
    StudentController: Object.assign(StudentController, StudentController),
Settings: Object.assign(Settings, Settings),
}

export default Controllers