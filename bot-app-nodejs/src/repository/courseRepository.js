const BaseRepository = require('./baseRepository');
const Course = require('../models/course');
const StudentCourse = require('../models/studentCourse');
const Student = require('../models/student');
const Module = require('../models/module');

class CourseRepository extends BaseRepository {
    constructor() {
        super(Course);
    }

    /**
     * Получить все курсы
     * @param {Object} options - Дополнительные опции
     * @returns {Promise<Array>}
     */
    async findAll(options = {}) {
        try {
            return await super.findAll(options);
        } catch (error) {
            console.error('Error finding all courses:', error);
            throw error;
        }
    }
}

module.exports = CourseRepository;